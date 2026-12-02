<?php

namespace App\Http\Controllers;

use App\Models\ChecklistRecepcion;
use App\Models\Cliente;
use App\Models\ContactoCliente;
use App\Models\Cotizacion;
use App\Models\EvidenciaFotografica;
use App\Models\MedicionCanal;
use App\Models\MrcComponente;
use App\Models\OrdenServicio;
use App\Models\SesionCalibracion;
use App\Models\User;
use App\Services\AuditLoggerService;
use App\Services\CertificateService;
use App\Services\GumCalculatorService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LimsWorkbenchController extends Controller
{
    public function index(Request $request, ?string $folio = null): View
    {
        $orden = $folio
            ? OrdenServicio::where('folio_certificado', $folio)->firstOrFail()
            : (OrdenServicio::where('folio_certificado', '26-0477')->first() ?? OrdenServicio::latest()->firstOrFail());

        $payload = $this->serializeWorkbenchData($orden);
        $initialTab = $request->query('tab', 'datosC');

        return view('lims.workbench', [
            'initialData' => $payload,
            'initialTab' => $initialTab,
        ]);
    }

    public function save(Request $request, string $folio): JsonResponse
    {
        $orden = OrdenServicio::with([
            'cliente',
            'contacto',
            'equipo.sensores',
            'checklist',
            'cotizacionPrincipal',
            'sesionCalibracion.mediciones.sensorConfig',
        ])->where('folio_certificado', $folio)->firstOrFail();

        $data = $request->all();
        $gum = app(GumCalculatorService::class);
        $audit = app(AuditLoggerService::class);

        $fechaCalRef = Carbon::parse($data['order']['fechaCalibracion'] ?? now()->toDateString());

        // Validación normativa ISO 17025: bloquear cilindros MRC caducados en backend
        if (! empty($data['channels']) && is_array($data['channels'])) {
            foreach ($data['channels'] as $ch) {
                if (! empty($ch['mrcId'])) {
                    $mrc = MrcComponente::with('cilindro')->find($ch['mrcId']);
                    if ($mrc && $mrc->cilindro && $mrc->cilindro->estaVencido($fechaCalRef)) {
                        return response()->json([
                            'message' => "BLOQUEO NORMATIVO ISO 17025: El cilindro {$mrc->cilindro->numero_lote} caducó el {$mrc->cilindro->fecha_caducidad->toDateString()} y no puede utilizarse.",
                        ], 422);
                    }
                }
            }
        }

        DB::transaction(function () use ($orden, $data, $gum, $audit) {
            $orderData = $data['order'] ?? [];

            // 1. Cliente & Contacto
            if (! empty($orderData['cliente']) && $orden->cliente) {
                $orden->cliente->update([
                    'razon_social' => $orderData['cliente']['razonSocial'] ?? $orden->cliente->razon_social,
                    'rfc' => $orderData['cliente']['rfc'] ?? $orden->cliente->rfc,
                    'calle_numero' => $orderData['cliente']['calle'] ?? $orden->cliente->calle_numero,
                    'colonia' => $orderData['cliente']['colonia'] ?? $orden->cliente->colonia,
                    'municipio_delegacion' => $orderData['cliente']['municipio'] ?? $orden->cliente->municipio_delegacion,
                    'estado' => $orderData['cliente']['estado'] ?? $orden->cliente->estado,
                    'codigo_postal' => $orderData['cliente']['cp'] ?? $orden->cliente->codigo_postal,
                ]);
            }

            if (! empty($orderData['contacto']) && $orden->contacto) {
                $orden->contacto->update([
                    'nombre' => $orderData['contacto']['nombre'] ?? $orden->contacto->nombre,
                    'email' => $orderData['contacto']['email'] ?? $orden->contacto->email,
                    'telefono' => $orderData['contacto']['telefono'] ?? $orden->contacto->telefono,
                    'celular' => $orderData['contacto']['celular'] ?? $orden->contacto->celular,
                ]);
            }

            // 2. Equipo
            if (! empty($orderData['equipo']) && $orden->equipo) {
                $tipoMap = ['Portátil' => 'PORTATIL', 'Fijo' => 'FIJO'];
                $tipoVal = $orderData['equipo']['tipo'] ?? 'PORTATIL';
                $orden->equipo->update([
                    'descripcion' => $orderData['equipo']['descripcion'] ?? $orden->equipo->descripcion,
                    'marca' => $orderData['equipo']['marca'] ?? $orden->equipo->marca,
                    'modelo' => $orderData['equipo']['modelo'] ?? $orden->equipo->modelo,
                    'numero_serie' => $orderData['equipo']['serie'] ?? $orden->equipo->numero_serie,
                    'id_interno_cliente' => $orderData['equipo']['idInterno'] ?? $orden->equipo->id_interno_cliente,
                    'tipo_equipo' => $tipoMap[$tipoVal] ?? strtoupper($tipoVal),
                    'codigo_acceso_personalizado' => $orderData['equipo']['codigoAccesoPersonalizado'] ?? $orden->equipo->codigo_acceso_personalizado,
                    'instrucciones_mantenimiento' => $orderData['equipo']['instruccionesMantenimiento'] ?? $orden->equipo->instrucciones_mantenimiento,
                    'manual_url' => $orderData['equipo']['manualUrl'] ?? $orden->equipo->manual_url,
                ]);
            }

            // 3. Solicitud FA71.1_0
            $fa = $orderData['solicitudFA71_1'] ?? [];
            $pagoMap = ['Contado' => 'CONTADO', 'Crédito' => 'CREDITO', 'Anticipo' => 'ANTICIPO'];
            $condPago = $fa['condicionPago'] ?? $orden->condicion_pago;
            $orden->update([
                'condicion_pago' => $pagoMap[$condPago] ?? strtoupper($condPago),
                'cap_metodo' => (bool) ($fa['capMetodo'] ?? $orden->cap_metodo),
                'cap_equipo' => (bool) ($fa['capEquipo'] ?? $orden->cap_equipo),
                'cap_personal' => (bool) ($fa['capPersonal'] ?? $orden->cap_personal),
                'cap_tiempo' => (bool) ($fa['capTiempo'] ?? $orden->cap_tiempo),
                'metodo_apropiado' => (bool) ($fa['metodoApropiado'] ?? $orden->metodo_apropiado),
                'observaciones_capacidad' => $fa['observaciones'] ?? $orden->observaciones_capacidad,
                'es_capaz' => (bool) ($fa['esCapaz'] ?? true),
                'servicio_aprobado' => (bool) ($fa['servicioAprobado'] ?? true),
            ]);

            // 4. Checklist FM74.1_0
            if (! empty($orderData['checklistFM74_1'])) {
                $chk = $orderData['checklistFM74_1'];
                $fechaRec = Carbon::parse($orderData['fechaRecepcion'] ?? now()->toDateString());
                $metodoMap = ['Paquetería' => 'PAQUETERIA', 'Entrega Personal' => 'ENTREGA_PERSONAL'];
                $metodo = $chk['metodoRecepcion'] ?? 'ENTREGA_PERSONAL';

                ChecklistRecepcion::updateOrCreate(
                    ['orden_id' => $orden->id],
                    [
                        'metodo_recepcion' => $metodoMap[$metodo] ?? strtoupper($metodo),
                        'paqueteria_nombre' => $chk['paqueteria'] ?? null,
                        'numero_guia' => $chk['numeroGuia'] ?? null,
                        'fecha_recepcion' => $fechaRec->toDateString(),
                        'fecha_estimada_termino' => $chk['fechaEstimadaTermino'] ?? $fechaRec->copy()->addDays(7)->toDateString(),
                        'fecha_limite_resguardo' => $chk['fechaLimiteResguardo'] ?? $fechaRec->copy()->addYears(2)->toDateString(),
                        'recibido_por_nombre' => $chk['recibidoPor'] ?? 'Recepción',
                        'incluye_cargador' => (bool) ($chk['accesorios']['cargador'] ?? false),
                        'incluye_baterias' => (bool) ($chk['accesorios']['baterias'] ?? false),
                        'incluye_accesorios_cal' => (bool) ($chk['accesorios']['accesoriosCalibracion'] ?? false),
                        'incluye_certificado_anterior' => (bool) ($chk['accesorios']['certificadoAnterior'] ?? false),
                        'incluye_documentacion' => (bool) ($chk['accesorios']['documentacion'] ?? false),
                        'calibracion_vencida' => (bool) ($chk['integridad']['calibracionVencida'] ?? true),
                        'tornillos_completos' => (bool) ($chk['integridad']['tornillosCompletos'] ?? true),
                        'buen_estado_carcasa' => (bool) ($chk['integridad']['buenEstadoCarcasa'] ?? true),
                        'equipo_enciende' => (bool) ($chk['integridad']['equipoEnciende'] ?? true),
                        'buen_estado_pantalla' => (bool) ($chk['integridad']['buenEstadoPantalla'] ?? true),
                        'observaciones_recepcion' => $chk['observaciones'] ?? null,
                    ]
                );
            }

            // 5. Cotización FA71.2_0
            if (! empty($orderData['cotizacionFA71_2'])) {
                $cotData = $orderData['cotizacionFA71_2'];
                $estatusMap = ['Pendiente' => 'PENDIENTE', 'Aprobada' => 'APROBADA', 'Rechazada' => 'RECHAZADA'];
                $cot = Cotizacion::firstOrNew(['orden_id' => $orden->id]);
                $cot->numero_cotizacion = $cotData['numeroCotizacion'] ?? ($cot->numero_cotizacion ?: 'COT-'.now()->format('Y').'-'.$orden->id);
                $cot->fecha_emision = $cot->fecha_emision ?: now()->toDateString();
                $cot->estatus = $estatusMap[$cotData['estatus'] ?? 'PENDIENTE'] ?? strtoupper($cotData['estatus'] ?? 'PENDIENTE');
                $cot->partidas = $cotData['partidas'] ?? [];
                $cot->recalcularTotales();
                $cot->save();
            }

            // 6. Sesión de Diagnóstico + Calibración (FM74.2_0 + FM72.1_1)
            $amb = $orderData['condicionesAmbientales'] ?? [];
            $diag = $orderData['diagnosticoFM74_2'] ?? [];

            $sesion = SesionCalibracion::firstOrCreate(
                ['orden_id' => $orden->id],
                [
                    'fecha_diagnostico' => $orderData['fechaRecepcion'] ?? now()->toDateString(),
                    'fecha_calibracion' => $orderData['fechaCalibracion'] ?? now()->toDateString(),
                ]
            );

            if (! $sesion->bloqueada) {
                $sesion->update([
                    'fecha_calibracion' => $orderData['fechaCalibracion'] ?? $sesion->fecha_calibracion,
                    'temp_inicial_c' => (float) ($amb['tempInicial'] ?? $sesion->temp_inicial_c),
                    'temp_final_c' => (float) ($amb['tempFinal'] ?? $sesion->temp_final_c),
                    'humedad_inicial_pct' => (float) ($amb['humedadInicial'] ?? $sesion->humedad_inicial_pct),
                    'humedad_final_pct' => (float) ($amb['humedadFinal'] ?? $sesion->humedad_final_pct),
                    'presion_inicial_hpa' => (float) ($amb['presionInicial'] ?? $sesion->presion_inicial_hpa),
                    'presion_final_hpa' => (float) ($amb['presionFinal'] ?? $sesion->presion_final_hpa),
                    'requiere_correccion_externa' => (bool) ($diag['correccionExterna'] ?? false),
                    'requiere_correccion_interna' => (bool) ($diag['correccionInterna'] ?? false),
                    'observaciones_diagnostico' => $diag['observaciones'] ?? null,
                ]);

                if ($sesion->requiere_correccion_externa || $sesion->requiere_correccion_interna) {
                    if ($orden->estatus !== 'CERTIFICADO_EMITIDO') {
                        $orden->update(['estatus' => 'COTIZADO']);
                    }
                }

                // Actualizar mediciones de cada canal con cálculo GUM en servidor
                foreach (($data['channels'] ?? []) as $ch) {
                    $medicion = MedicionCanal::with('sensorConfig')->find($ch['id'] ?? 0);
                    if (! $medicion || $medicion->sesion_id !== $sesion->id) {
                        continue;
                    }
                    $mrc = MrcComponente::find($ch['mrcId'] ?? $medicion->mrc_componente_id);
                    if (! $mrc) {
                        continue;
                    }

                    $medicion->mrc_componente_id = $mrc->id;
                    $medicion->lectura_diagnostico_cruda = (float) ($ch['lecturaDiagnosticoCruda'] ?? 0);
                    $medicion->l1_cruda = (float) ($ch['l1Cruda'] ?? 0);
                    $medicion->l2_cruda = (float) ($ch['l2Cruda'] ?? 0);
                    $medicion->l3_cruda = (float) ($ch['l3Cruda'] ?? 0);

                    $gum->hydrateMedicion($medicion, $medicion->sensorConfig, $mrc);
                    $medicion->save();
                }
            }

            $audit->log(
                tabla: 'ordenes_servicio',
                registroId: $orden->id,
                accion: 'UPDATE',
                usuarioId: Auth::id(),
                datosNuevos: ['folio' => $orden->folio_certificado, 'origen' => 'Mesa de Trabajo Frontend']
            );
        });

        return response()->json([
            'message' => "Expediente {$orden->folio_certificado} guardado con cálculo GUM validado en servidor.",
            'data' => $this->serializeWorkbenchData($orden->fresh()),
        ]);
    }

    public function toggleLock(Request $request, string $folio): JsonResponse
    {
        $orden = OrdenServicio::with('sesionCalibracion')->where('folio_certificado', $folio)->firstOrFail();
        $sesion = $orden->sesionCalibracion;

        if (! $sesion) {
            return response()->json(['message' => 'Esta orden aún no tiene sesión de calibración iniciada.'], 422);
        }

        $bloquear = (bool) $request->boolean('bloquear', ! $sesion->bloqueada);
        $gerente = Auth::user() ?? User::where('rol', 'GERENTE_TECNICO')->first();

        if ($bloquear) {
            app(CertificateService::class)->emitForOrder($orden, $gerente);
            $msg = "Hoja firmada, bloqueada y Certificado {$orden->folio_certificado} emitido con hash SHA-256 y QR.";
        } else {
            $sesion->update(['bloqueada' => false]);
            app(AuditLoggerService::class)->log('sesiones_calibracion', $sesion->id, 'UNLOCK', $gerente?->id, ['bloqueada' => true], ['bloqueada' => false]);
            $msg = 'Hoja desbloqueada para edición técnica.';
        }

        return response()->json([
            'message' => $msg,
            'data' => $this->serializeWorkbenchData($orden->fresh()),
        ]);
    }

    public function uploadEvidence(Request $request, string $folio): JsonResponse
    {
        $request->validate([
            'foto' => ['required', 'image', 'max:8192'],
            'etapa' => ['nullable', 'in:RECEPCION,DIAGNOSTICO'],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ]);

        $etapa = strtoupper((string) $request->input('etapa', 'RECEPCION'));
        $orden = OrdenServicio::with('checklist')->where('folio_certificado', $folio)->firstOrFail();
        $checklist = $orden->checklist ?? ChecklistRecepcion::create([
            'orden_id' => $orden->id,
            'metodo_recepcion' => 'ENTREGA_PERSONAL',
            'fecha_recepcion' => now()->toDateString(),
            'fecha_estimada_termino' => now()->addDays(7)->toDateString(),
            'fecha_limite_resguardo' => now()->addYears(2)->toDateString(),
        ]);

        $folder = $etapa === 'DIAGNOSTICO' ? 'evidencias/diagnostico' : 'evidencias/recepcion';
        $path = $request->file('foto')->store($folder, 'public');

        $defaultDesc = $etapa === 'DIAGNOSTICO'
            ? 'Evidencia fotográfica de diagnóstico (FM74.2_0)'
            : 'Evidencia fotográfica de recepción (FM74.1_0)';

        $evidencia = EvidenciaFotografica::create([
            'orden_id' => $orden->id,
            'checklist_id' => $checklist->id,
            'etapa' => $etapa,
            'archivo_url' => '/storage/'.$path,
            'descripcion' => trim((string) $request->input('descripcion')) ?: $defaultDesc,
        ]);

        app(AuditLoggerService::class)->log(
            tabla: 'evidencias_fotograficas',
            registroId: $evidencia->id,
            accion: 'UPLOAD_PHOTO',
            usuarioId: Auth::id(),
            datosNuevos: [
                'folio' => $orden->folio_certificado,
                'etapa' => $etapa,
                'descripcion' => $evidencia->descripcion,
            ]
        );

        return response()->json([
            'message' => $etapa === 'DIAGNOSTICO'
                ? 'Fotografía de diagnóstico guardada en el expediente.'
                : 'Fotografía de recepción guardada en el expediente.',
            'evidencia' => [
                'id' => $evidencia->id,
                'etapa' => $evidencia->etapa,
                'url' => $evidencia->archivo_url,
                'descripcion' => $evidencia->descripcion,
                'fecha' => $evidencia->created_at?->format('Y-m-d H:i'),
            ],
        ]);
    }

    public function deleteEvidence(string $folio, EvidenciaFotografica $evidencia): JsonResponse
    {
        $orden = OrdenServicio::where('folio_certificado', $folio)->firstOrFail();

        if ($evidencia->orden_id !== null && $evidencia->orden_id !== $orden->id) {
            abort(403, 'La evidencia no pertenece a esta orden.');
        }

        $relativePath = ltrim(str_replace('/storage/', '', (string) $evidencia->archivo_url), '/');
        if ($relativePath !== '' && Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
        }

        $evidenciaId = $evidencia->id;
        $etapa = $evidencia->etapa;
        $evidencia->delete();

        app(AuditLoggerService::class)->log(
            tabla: 'evidencias_fotograficas',
            registroId: $evidenciaId,
            accion: 'DELETE_PHOTO',
            usuarioId: Auth::id(),
            datosAnteriores: ['folio' => $orden->folio_certificado, 'etapa' => $etapa]
        );

        return response()->json([
            'message' => 'Fotografía eliminada del expediente.',
        ]);
    }

    private function serializeWorkbenchData(OrdenServicio $orden): array
    {
        $orden->load([
            'cliente',
            'contacto',
            'equipo.sensores',
            'equipo.guiaEquipo',
            'checklist.evidencias',
            'evidencias',
            'cotizacionPrincipal',
            'sesionCalibracion.mediciones.sensorConfig',
            'sesionCalibracion.mediciones.mrcComponente.cilindro',
            'sesionCalibracion.tecnico',
            'sesionCalibracion.gerenteAutoriza',
            'certificado',
        ]);

        $mrcCatalog = MrcComponente::with('cilindro')
            ->get()
            ->map(fn (MrcComponente $c) => [
                'id' => $c->id,
                'marca' => $c->cilindro->marca,
                'lote' => $c->cilindro->numero_lote,
                'gas' => $c->gas_analito,
                'analitoKey' => $c->analito_key,
                'valorCertificado' => (float) $c->valor_certificado,
                'incertidumbreU' => (float) $c->incertidumbre_expandida,
                'k' => (float) $c->factor_k,
                'unidadSI' => $c->unidad_si,
                'caducidad' => $c->cilindro->fecha_caducidad->toDateString(),
                'trazabilidad' => $c->cilindro->trazabilidad,
            ])
            ->values()
            ->all();

        $pagoDisplay = ['CONTADO' => 'Contado', 'CREDITO' => 'Crédito', 'ANTICIPO' => 'Anticipo'];
        $tipoDisplay = ['PORTATIL' => 'Portátil', 'FIJO' => 'Fijo'];
        $metodoDisplay = ['ENTREGA_PERSONAL' => 'Entrega Personal', 'PAQUETERIA' => 'Paquetería'];
        $cotEstatusDisplay = ['PENDIENTE' => 'Pendiente', 'APROBADA' => 'Aprobada', 'RECHAZADA' => 'Rechazada'];

        $chk = $orden->checklist;
        $cot = $orden->cotizacionPrincipal;
        $sesion = $orden->sesionCalibracion;
        $cert = $orden->certificado;

        $verifyUrl = url("/verify/{$orden->folio_certificado}");
        $qrSvg = app(CertificateService::class)->generateQrSvg($verifyUrl);

        $channels = $sesion
            ? $sesion->mediciones
                ->sortBy(fn ($m) => $m->sensorConfig?->orden_canal ?? 99)
                ->map(fn (MedicionCanal $m) => [
                    'id' => $m->id,
                    'canal' => $m->sensorConfig->orden_canal,
                    'nombreSensor' => $m->sensorConfig->nombre_sensor,
                    'analito' => $m->sensorConfig->analito ?? $m->mrcComponente->gas_analito,
                    'mrcId' => $m->mrc_componente_id,
                    'unidadEquipo' => $m->sensorConfig->unidad_lectura_equipo,
                    'unidadSI' => $m->sensorConfig->unidad_si,
                    'tieneConversionLEL' => (bool) $m->sensorConfig->tiene_conversion_lel,
                    'factorConversion' => (float) $m->sensorConfig->factor_conversion,
                    'resolucionEquipo' => (float) $m->sensorConfig->resolucion,
                    'decimalesReporte' => (int) $m->sensorConfig->decimales_reporte,
                    'usarFactorStudent' => (bool) $m->sensorConfig->usar_factor_student,
                    'lecturaDiagnosticoCruda' => (float) $m->lectura_diagnostico_cruda,
                    'l1Cruda' => (float) $m->l1_cruda,
                    'l2Cruda' => (float) $m->l2_cruda,
                    'l3Cruda' => (float) $m->l3_cruda,
                ])
                ->values()
                ->all()
            : [];

        $fechaCal = $sesion?->fecha_calibracion?->toDateString() ?? now()->toDateString();
        $guiaEquipo = $orden->equipo?->resolverGuiaTecnica();

        return [
            'guiaEquipo' => $guiaEquipo ? [
                'id' => $guiaEquipo->id,
                'marca' => $guiaEquipo->marca,
                'modelo' => $guiaEquipo->modelo,
                'titulo' => $guiaEquipo->titulo,
                'codigoAcceso' => $orden->equipo?->codigo_acceso_personalizado ?: $guiaEquipo->codigo_acceso,
                'flujoRecomendado' => $guiaEquipo->flujo_recomendado_lpm,
                'tiempoEstabilizacionSeg' => $guiaEquipo->tiempo_estabilizacion_seg,
                'pasosModoMantenimiento' => collect($guiaEquipo->pasos_modo_mantenimiento ?? [])->pluck('paso')->filter()->values()->all(),
                'pasosCalibracion' => collect($guiaEquipo->pasos_calibracion ?? [])->pluck('paso')->filter()->values()->all(),
                'advertencias' => $guiaEquipo->advertencias,
                'manualUrl' => $orden->equipo?->manual_url ?: $guiaEquipo->manual_url,
            ] : null,
            'catalogoMrc' => $mrcCatalog,
            'ordenesDisponibles' => OrdenServicio::with(['cliente', 'equipo'])
                ->orderBy('folio_certificado')
                ->get()
                ->map(fn ($o) => [
                    'folio' => $o->folio_certificado,
                    'cliente' => $o->cliente?->razon_social,
                    'equipo' => "{$o->equipo?->marca} {$o->equipo?->modelo}",
                    'estatus' => $o->estatus,
                ])
                ->all(),
            'stats' => [
                'clientesCount' => Cliente::count(),
                'contactosCount' => ContactoCliente::count(),
                'mrcVigentesCount' => collect($mrcCatalog)->filter(fn ($m) => $m['caducidad'] > now()->toDateString())->pluck('lote')->unique()->count(),
            ],
            'calibracionBloqueada' => (bool) ($sesion?->bloqueada ?? false),
            'verifyUrl' => $verifyUrl,
            'qrSvg' => $qrSvg,
            'certificadoHash' => $cert?->hash_sha256,
            'order' => [
                'folio' => $orden->folio_certificado,
                'estatus' => $orden->estatus,
                'fechaSolicitud' => $orden->fecha_solicitud?->toDateString() ?? now()->toDateString(),
                'fechaRecepcion' => $chk?->fecha_recepcion?->toDateString() ?? now()->toDateString(),
                'fechaCalibracion' => $fechaCal,
                'fechaEmision' => $cert?->fecha_emision?->toDateString() ?? now()->toDateString(),
                'fechaProximaSugerida' => $cert?->fecha_proxima_sugerida?->toDateString() ?? Carbon::parse($fechaCal)->addDays(365)->toDateString(),
                'cliente' => [
                    'numeroCliente' => $orden->cliente?->numero_cliente ?? 'SIN-ID',
                    'razonSocial' => $orden->cliente?->razon_social ?? '',
                    'rfc' => $orden->cliente?->rfc ?? '',
                    'calle' => $orden->cliente?->calle_numero ?? '',
                    'colonia' => $orden->cliente?->colonia ?? '',
                    'municipio' => $orden->cliente?->municipio_delegacion ?? '',
                    'estado' => $orden->cliente?->estado ?? '',
                    'cp' => $orden->cliente?->codigo_postal ?? '',
                ],
                'contacto' => [
                    'nombre' => $orden->contacto?->nombre ?? '',
                    'telefono' => $orden->contacto?->telefono ?? '',
                    'celular' => $orden->contacto?->celular ?? '',
                    'email' => $orden->contacto?->email ?? '',
                ],
                'equipo' => [
                    'descripcion' => $orden->equipo?->descripcion ?? 'Detector multigas',
                    'marca' => $orden->equipo?->marca ?? '',
                    'modelo' => $orden->equipo?->modelo ?? '',
                    'serie' => $orden->equipo?->numero_serie ?? '',
                    'idInterno' => $orden->equipo?->id_interno_cliente ?? 'N/A',
                    'tipo' => $tipoDisplay[$orden->equipo?->tipo_equipo ?? 'PORTATIL'] ?? 'Portátil',
                    'codigoAccesoPersonalizado' => $orden->equipo?->codigo_acceso_personalizado ?? '',
                    'instruccionesMantenimiento' => $orden->equipo?->instrucciones_mantenimiento ?? '',
                    'manualUrl' => $orden->equipo?->manual_url ?? '',
                ],
                'solicitudFA71_1' => [
                    'condicionPago' => $pagoDisplay[$orden->condicion_pago] ?? 'Crédito',
                    'magnitud' => $orden->magnitud_medir,
                    'metodo' => $orden->metodo_solicitado,
                    'alcanceRequerido' => $orden->alcance_requerido ?? '',
                    'incertidumbreRequerida' => $orden->incertidumbre_requerida ?? '',
                    'capMetodo' => (bool) $orden->cap_metodo,
                    'capEquipo' => (bool) $orden->cap_equipo,
                    'capPersonal' => (bool) $orden->cap_personal,
                    'capTiempo' => (bool) $orden->cap_tiempo,
                    'subcontratacion' => (bool) $orden->requiere_subcontratacion,
                    'desviaciones' => (bool) $orden->existen_desviaciones,
                    'metodoApropiado' => (bool) $orden->metodo_apropiado,
                    'esCapaz' => (bool) ($orden->es_capaz ?? true),
                    'servicioAprobado' => (bool) ($orden->servicio_aprobado ?? false),
                    'observaciones' => $orden->observaciones_capacidad ?? '',
                ],
                'checklistFM74_1' => [
                    'metodoRecepcion' => $metodoDisplay[$chk?->metodo_recepcion ?? 'ENTREGA_PERSONAL'] ?? 'Entrega Personal',
                    'paqueteria' => $chk?->paqueteria_nombre ?? 'Entrega Personal',
                    'numeroGuia' => $chk?->numero_guia ?? 'N/A',
                    'fechaEstimadaTermino' => $chk?->fecha_estimada_termino?->toDateString() ?? now()->addDays(7)->toDateString(),
                    'fechaLimiteResguardo' => $chk?->fecha_limite_resguardo?->toDateString() ?? now()->addYears(2)->toDateString(),
                    'recibidoPor' => $chk?->recibido_por_nombre ?? 'Diana Esteves (Recepción)',
                    'accesorios' => [
                        'cargador' => (bool) ($chk?->incluye_cargador ?? false),
                        'baterias' => (bool) ($chk?->incluye_baterias ?? false),
                        'accesoriosCalibracion' => (bool) ($chk?->incluye_accesorios_cal ?? false),
                        'certificadoAnterior' => (bool) ($chk?->incluye_certificado_anterior ?? false),
                        'documentacion' => (bool) ($chk?->incluye_documentacion ?? false),
                    ],
                    'integridad' => [
                        'calibracionVencida' => (bool) ($chk?->calibracion_vencida ?? true),
                        'tornillosCompletos' => (bool) ($chk?->tornillos_completos ?? true),
                        'buenEstadoCarcasa' => (bool) ($chk?->buen_estado_carcasa ?? true),
                        'equipoEnciende' => (bool) ($chk?->equipo_enciende ?? true),
                        'buenEstadoPantalla' => (bool) ($chk?->buen_estado_pantalla ?? true),
                    ],
                    'observaciones' => $chk?->observaciones_recepcion ?? '',
                    'evidencias' => $orden->evidencias
                        ->filter(fn ($e) => ($e->etapa ?? 'RECEPCION') === 'RECEPCION')
                        ->map(fn ($e) => [
                            'id' => $e->id,
                            'etapa' => 'RECEPCION',
                            'url' => $e->archivo_url,
                            'descripcion' => $e->descripcion,
                            'fecha' => $e->created_at?->format('Y-m-d H:i'),
                        ])->values()->all(),
                ],
                'diagnosticoFM74_2' => [
                    'correccionExterna' => (bool) ($sesion?->requiere_correccion_externa ?? false),
                    'correccionInterna' => (bool) ($sesion?->requiere_correccion_interna ?? false),
                    'observaciones' => $sesion?->observaciones_diagnostico ?? '',
                    'evidencias' => $orden->evidencias
                        ->filter(fn ($e) => $e->etapa === 'DIAGNOSTICO')
                        ->map(fn ($e) => [
                            'id' => $e->id,
                            'etapa' => 'DIAGNOSTICO',
                            'url' => $e->archivo_url,
                            'descripcion' => $e->descripcion,
                            'fecha' => $e->created_at?->format('Y-m-d H:i'),
                        ])->values()->all(),
                ],
                'cotizacionFA71_2' => [
                    'numeroCotizacion' => $cot?->numero_cotizacion ?? 'COT-2026-PEND',
                    'estatus' => $cotEstatusDisplay[$cot?->estatus ?? 'PENDIENTE'] ?? 'Pendiente',
                    'partidas' => $cot?->partidas ?? [
                        ['id' => 1, 'concepto' => 'Servicio de Calibración Acreditada Detector Multigas', 'cantidad' => 1, 'precioUnitario' => 3450.0],
                    ],
                ],
                'condicionesAmbientales' => [
                    'tempInicial' => (float) ($sesion?->temp_inicial_c ?? 18.0),
                    'tempFinal' => (float) ($sesion?->temp_final_c ?? 17.9),
                    'humedadInicial' => (float) ($sesion?->humedad_inicial_pct ?? 60.0),
                    'humedadFinal' => (float) ($sesion?->humedad_final_pct ?? 59.4),
                    'presionInicial' => (float) ($sesion?->presion_inicial_hpa ?? 785.0),
                    'presionFinal' => (float) ($sesion?->presion_final_hpa ?? 785.0),
                ],
                'firmas' => [
                    'tecnico' => $sesion?->tecnico?->name ?? 'Luis A. Chávez Almazán',
                    'puestoTecnico' => $sesion?->tecnico?->puesto ?? 'Técnico en Calibración',
                    'gerente' => $sesion?->gerenteAutoriza?->name ?? 'Ing. Miguel Barrera',
                    'puestoGerente' => $sesion?->gerenteAutoriza?->puesto ?? 'Gerente Técnico',
                ],
            ],
            'channels' => $channels,
        ];
    }
}
