<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\ContactoCliente;
use App\Services\AuditLoggerService;
use App\Services\ExcelLimsImporterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EtlMigrationController extends Controller
{
    public function index(ExcelLimsImporterService $importer): View
    {
        $realExcelPath = base_path('docs/26-0477 - TCEM TECHNICAL - GMI - GS700 - 724295.xlsx');
        $rawCatalogs = file_exists($realExcelPath)
            ? $importer->extractRawCatalogs($realExcelPath)
            : null;

        return view('lims.etl', [
            'dbStats' => [
                'clientes' => Cliente::count(),
                'contactos' => ContactoCliente::count(),
            ],
            'realExcelCatalogs' => $rawCatalogs,
            'realExcelName' => file_exists($realExcelPath) ? basename($realExcelPath) : null,
        ]);
    }

    public function import(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'clientes' => ['required', 'array'],
            'clientes.*.numeroCliente' => ['nullable', 'string', 'max:30'],
            'clientes.*.razonSocial' => ['required', 'string', 'max:255'],
            'clientes.*.rfc' => ['nullable', 'string', 'max:20'],
            'clientes.*.calleNumero' => ['nullable', 'string', 'max:255'],
            'clientes.*.colonia' => ['nullable', 'string', 'max:150'],
            'clientes.*.municipio' => ['nullable', 'string', 'max:150'],
            'clientes.*.estado' => ['nullable', 'string', 'max:100'],
            'clientes.*.cp' => ['nullable', 'string', 'max:15'],
            'contactos' => ['nullable', 'array'],
        ]);

        $start = microtime(true);
        $clientesInsertados = 0;
        $contactosInsertados = 0;
        $omitidos = 0;

        DB::transaction(function () use ($validated, &$clientesInsertados, &$contactosInsertados, &$omitidos) {
            $mapByNumero = [];
            $mapByRazon = [];

            foreach ($validated['clientes'] as $c) {
                $num = trim((string) ($c['numeroCliente'] ?? '')) ?: null;
                $razon = trim((string) $c['razonSocial']);

                $cliente = $num
                    ? Cliente::updateOrCreate(
                        ['numero_cliente' => $num],
                        [
                            'razon_social' => $razon,
                            'rfc' => trim((string) ($c['rfc'] ?? '')) ?: null,
                            'calle_numero' => trim((string) ($c['calleNumero'] ?? '')) ?: null,
                            'colonia' => trim((string) ($c['colonia'] ?? '')) ?: null,
                            'municipio_delegacion' => trim((string) ($c['municipio'] ?? '')) ?: null,
                            'estado' => trim((string) ($c['estado'] ?? '')) ?: null,
                            'codigo_postal' => trim((string) ($c['cp'] ?? '')) ?: null,
                            'activo' => true,
                        ]
                    )
                    : Cliente::updateOrCreate(
                        ['razon_social' => $razon],
                        [
                            'rfc' => trim((string) ($c['rfc'] ?? '')) ?: null,
                            'calle_numero' => trim((string) ($c['calleNumero'] ?? '')) ?: null,
                            'colonia' => trim((string) ($c['colonia'] ?? '')) ?: null,
                            'municipio_delegacion' => trim((string) ($c['municipio'] ?? '')) ?: null,
                            'estado' => trim((string) ($c['estado'] ?? '')) ?: null,
                            'codigo_postal' => trim((string) ($c['cp'] ?? '')) ?: null,
                            'activo' => true,
                        ]
                    );

                if ($num) {
                    $mapByNumero[$num] = $cliente->id;
                }
                $mapByRazon[mb_strtoupper($razon)] = $cliente->id;
                $clientesInsertados++;
            }

            foreach (($validated['contactos'] ?? []) as $cnt) {
                $targetNum = trim((string) ($cnt['matchedNumeroCliente'] ?? ''));
                $targetRazon = mb_strtoupper(trim((string) ($cnt['matchedRazonSocial'] ?? '')));

                $clienteId = ($targetNum && isset($mapByNumero[$targetNum]))
                    ? $mapByNumero[$targetNum]
                    : ($mapByRazon[$targetRazon] ?? null);

                if (! $clienteId) {
                    $omitidos++;
                    continue;
                }

                $nombre = trim((string) ($cnt['nombre'] ?? ''));
                $email = trim((string) ($cnt['email'] ?? '')) ?: null;

                if ($nombre === '') {
                    $omitidos++;
                    continue;
                }

                ContactoCliente::updateOrCreate(
                    [
                        'cliente_id' => $clienteId,
                        'nombre' => $nombre,
                    ],
                    [
                        'email' => $email,
                        'telefono' => trim((string) ($cnt['telefono'] ?? '')) ?: null,
                        'celular' => trim((string) ($cnt['celular'] ?? '')) ?: null,
                    ]
                );

                $contactosInsertados++;
            }

            app(AuditLoggerService::class)->log(
                tabla: 'clientes',
                registroId: 0,
                accion: 'ETL_IMPORT',
                usuarioId: Auth::id(),
                datosNuevos: [
                    'clientes_procesados' => $clientesInsertados,
                    'contactos_vinculados' => $contactosInsertados,
                    'contactos_huerfanos_omitidos' => $omitidos,
                ]
            );
        });

        $elapsedMs = (int) round((microtime(true) - $start) * 1000);

        return response()->json([
            'message' => "Transacción ACID completada: {$clientesInsertados} clientes y {$contactosInsertados} contactos importados a la base de datos.",
            'clientes_importados' => $clientesInsertados,
            'contactos_importados' => $contactosInsertados,
            'omitidos' => $omitidos,
            'elapsed_ms' => max(1, $elapsedMs),
            'totales_bd' => [
                'clientes' => Cliente::count(),
                'contactos' => ContactoCliente::count(),
            ],
        ]);
    }
}
