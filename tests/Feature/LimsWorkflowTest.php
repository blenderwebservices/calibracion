<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\CilindroMrc;
use App\Models\Cliente;
use App\Models\OrdenServicio;
use App\Models\User;
use Database\Seeders\LimsEnjoySafetySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LimsWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(LimsEnjoySafetySeeder::class);
    }

    public function test_frontend_workbench_etl_and_qr_verification_pages_render_ok(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('26-0477')
            ->assertSee('TCEM TECHNICAL')
            ->assertSee('PIN Servicio: 1234');

        $this->get('/ordenes/26-0478')
            ->assertStatus(200)
            ->assertSee('26-0478');

        $this->get('/etl')
            ->assertStatus(200)
            ->assertSee('lims-etl-root');

        $this->get('/verify/26-0477')
            ->assertStatus(200)
            ->assertSee('CERTIFICADO AUTÉNTICO VERIFICADO')
            ->assertSee('26-0477')
            ->assertSee('724295');
    }

    public function test_backend_blocks_expired_mrc_cylinder_on_save(): void
    {
        $orden = OrdenServicio::with('sesionCalibracion.mediciones')->where('folio_certificado', '26-0477')->firstOrFail();
        $medicion = $orden->sesionCalibracion->mediciones->first();
        $expiredMrc = CilindroMrc::where('numero_lote', 'L-490112-EXP')->firstOrFail()->componentes()->firstOrFail();

        $response = $this->postJson('/api/ordenes/26-0477/save', [
            'order' => [
                'fechaCalibracion' => '2026-12-02',
            ],
            'channels' => [
                [
                    'id' => $medicion->id,
                    'mrcId' => $expiredMrc->id,
                    'lecturaDiagnosticoCruda' => 51,
                    'l1Cruda' => 52,
                    'l2Cruda' => 53,
                    'l3Cruda' => 52,
                ],
            ],
        ]);

        $response->assertStatus(422)
            ->assertJsonFragment(['message' => 'BLOQUEO NORMATIVO ISO 17025: El cilindro L-490112-EXP caducó el 2025-10-01 y no puede utilizarse.']);
    }

    public function test_save_and_lock_recalculates_gum_and_writes_audit_log(): void
    {
        $orden = OrdenServicio::with('sesionCalibracion.mediciones')->where('folio_certificado', '26-0477')->firstOrFail();
        $medicion = $orden->sesionCalibracion->mediciones->first();

        $this->postJson('/api/ordenes/26-0477/save', [
            'order' => [
                'fechaCalibracion' => '2026-12-02',
                'condicionesAmbientales' => [
                    'tempInicial' => 19.0,
                    'tempFinal' => 19.2,
                    'humedadInicial' => 55.0,
                    'humedadFinal' => 56.0,
                    'presionInicial' => 785.0,
                    'presionFinal' => 785.0,
                ],
            ],
            'channels' => [
                [
                    'id' => $medicion->id,
                    'mrcId' => $medicion->mrc_componente_id,
                    'lecturaDiagnosticoCruda' => 51.0,
                    'l1Cruda' => 51.0,
                    'l2Cruda' => 51.0,
                    'l3Cruda' => 51.0,
                ],
            ],
        ])->assertStatus(200);

        $this->assertTrue(AuditLog::where('tabla_afectada', 'ordenes_servicio')->where('accion', 'UPDATE')->exists());

        $this->postJson('/api/ordenes/26-0477/lock', ['bloquear' => true])
            ->assertStatus(200)
            ->assertJsonPath('data.calibracionBloqueada', true);
    }

    public function test_etl_import_persists_cleaned_clients_and_contacts_in_acid_transaction(): void
    {
        $response = $this->postJson('/api/etl/import', [
            'clientes' => [
                [
                    'numeroCliente' => 'TMP-9001',
                    'razonSocial' => 'GS TECNOLOGIA APLICADA, S.A. DE C.V.',
                    'rfc' => 'GTA110428K91',
                    'estado' => 'Ciudad de México',
                    'cp' => '07630',
                ],
            ],
            'contactos' => [
                [
                    'nombre' => 'Ariel Sánchez Hernández',
                    'email' => 'asanchez@gstecnologia.com.mx',
                    'telefono' => '55 5368 9010',
                    'celular' => '55 5368 9010',
                    'matchedNumeroCliente' => 'TMP-9001',
                    'matchedRazonSocial' => 'GS TECNOLOGIA APLICADA, S.A. DE C.V.',
                ],
            ],
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('clientes_importados', 1)
            ->assertJsonPath('contactos_importados', 1);

        $this->assertDatabaseHas('clientes', ['numero_cliente' => 'TMP-9001', 'codigo_postal' => '07630']);
        $cliente = Cliente::where('numero_cliente', 'TMP-9001')->firstOrFail();
        $this->assertDatabaseHas('contactos_cliente', ['cliente_id' => $cliente->id, 'email' => 'asanchez@gstecnologia.com.mx']);
    }

    public function test_real_excel_workbook_imports_catalogs_and_calibration_order(): void
    {
        $realExcel = base_path('docs/26-0477 - TCEM TECHNICAL - GMI - GS700 - 724295.xlsx');
        if (! file_exists($realExcel)) {
            $this->markTestSkipped('Archivo Excel real no presente en docs/.');
        }

        $this->artisan('lims:import-excel', ['path' => $realExcel])
            ->assertExitCode(0);

        $this->assertGreaterThanOrEqual(180, Cliente::count());
        $this->assertDatabaseHas('ordenes_servicio', ['folio_certificado' => '26-0477']);
    }

    public function test_diagnostic_photo_upload_and_delete_works_independently_from_reception(): void
    {
        Storage::fake('public');

        $photo = UploadedFile::fake()->create('sensor_o2.png', 100, 'image/png');

        $upload = $this->post('/api/ordenes/26-0477/evidencia', [
            'foto' => $photo,
            'etapa' => 'DIAGNOSTICO',
            'descripcion' => 'Lectura As-Found en pantalla GMI GS700',
        ], ['Accept' => 'application/json']);

        $upload->assertStatus(200)
            ->assertJsonPath('evidencia.etapa', 'DIAGNOSTICO')
            ->assertJsonPath('evidencia.descripcion', 'Lectura As-Found en pantalla GMI GS700');

        $evidenciaId = $upload->json('evidencia.id');
        $this->assertDatabaseHas('evidencias_fotograficas', [
            'id' => $evidenciaId,
            'etapa' => 'DIAGNOSTICO',
        ]);

        $this->deleteJson("/api/ordenes/26-0477/evidencia/{$evidenciaId}")
            ->assertStatus(200);

        $this->assertDatabaseMissing('evidencias_fotograficas', ['id' => $evidenciaId]);
    }

    public function test_filament_admin_panel_routes_work_for_authenticated_admin(): void
    {
        $admin = User::where('email', 'admin@enjoysafety.com.mx')->firstOrFail();

        $this->get('/admin')->assertRedirect('/admin/login');

        $this->actingAs($admin);

        foreach ([
            '/admin',
            '/admin/orden-servicios',
            '/admin/clientes',
            '/admin/equipos',
            '/admin/guia-equipos',
            '/admin/cilindro-mrcs',
            '/admin/cotizacions',
            '/admin/certificado-emitidos',
            '/admin/audit-logs',
            '/admin/users',
        ] as $url) {
            $this->get($url)->assertStatus(200);
        }
    }
}
