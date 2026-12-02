<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verificación de Certificado {{ $folio }} — Enjoy Safety LIMS</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <header class="bg-slate-900 text-white border-b border-slate-800 shadow-md">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/20 border border-emerald-400/40 flex items-center justify-center text-emerald-400 font-bold text-lg">
                    ES
                </div>
                <div>
                    <h1 class="font-bold text-base sm:text-lg tracking-tight">
                        ENJOY SAFETY <span class="text-emerald-400 font-normal">| Validación QR</span>
                    </h1>
                    <p class="text-xs text-slate-400">Verificación Oficial de Autenticidad • ISO/IEC 17025</p>
                </div>
            </div>
            <a href="{{ url('/') }}" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700">
                Ir a Mesa LIMS
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 py-8">
        @if(!$certificado)
            <div class="bg-white rounded-2xl border border-rose-200 shadow-sm p-8 text-center">
                <div class="w-14 h-14 mx-auto rounded-full bg-rose-100 text-rose-600 flex items-center justify-center font-bold text-2xl">
                    ✕
                </div>
                <h2 class="text-xl font-bold text-slate-900 mt-4">Certificado No Encontrado</h2>
                <p class="text-sm text-slate-600 mt-2">
                    No existe un certificado oficial emitido con el folio <strong class="font-mono">{{ $folio }}</strong> en el registro del Laboratorio Enjoy Safety.
                </p>
            </div>
        @else
            @php
                $orden = $certificado->orden;
                $sesion = $orden->sesionCalibracion;
                $vigente = $certificado->fecha_proxima_sugerida->isFuture();
            @endphp
            <div class="bg-white rounded-2xl border border-slate-200 shadow-md overflow-hidden">
                <div class="bg-emerald-600 text-white px-6 py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-1.5 text-xs font-semibold bg-emerald-700/80 px-2.5 py-1 rounded-full">
                            ✓ CERTIFICADO AUTÉNTICO VERIFICADO
                        </div>
                        <h2 class="text-2xl font-extrabold mt-2 font-mono">Folio {{ $certificado->folio_certificado }}</h2>
                        <p class="text-xs text-emerald-100 mt-0.5">Formato Controlado FM78.1_0 • Trazabilidad CENAM</p>
                    </div>
                    <div class="bg-white p-2 rounded-xl shadow-sm w-24 h-24 shrink-0 flex items-center justify-center [&>svg]:w-full [&>svg]:h-full">
                        {!! $qrSvg !!}
                    </div>
                </div>

                <div class="p-6 space-y-6 text-xs">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-slate-50 rounded-xl p-4 border border-slate-200">
                            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold mb-1">Titular / Cliente</div>
                            <div class="text-sm font-bold text-slate-900">{{ $orden->cliente->razon_social }}</div>
                            <div class="text-slate-600 mt-1">{{ $orden->cliente->direccion_completa }}</div>
                            <div class="font-mono text-slate-500 mt-1">RFC: {{ $orden->cliente->rfc ?: 'N/A' }}</div>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-4 border border-slate-200">
                            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold mb-1">Instrumento Calibrado</div>
                            <div class="text-sm font-bold text-slate-900">{{ $orden->equipo->marca }} {{ $orden->equipo->modelo }}</div>
                            <div class="text-slate-600 mt-1">{{ $orden->equipo->descripcion }} ({{ $orden->equipo->tipo_equipo }})</div>
                            <div class="font-mono text-slate-700 font-bold mt-1">No. Serie: {{ $orden->equipo->numero_serie }}</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                            <span class="block text-[10px] text-slate-500 uppercase">Emisión</span>
                            <strong class="font-mono text-slate-900">{{ $certificado->fecha_emision->format('Y-m-d') }}</strong>
                        </div>
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                            <span class="block text-[10px] text-slate-500 uppercase">Próx. Sugerida</span>
                            <strong class="font-mono {{ $vigente ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ $certificado->fecha_proxima_sugerida->format('Y-m-d') }}
                            </strong>
                        </div>
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                            <span class="block text-[10px] text-slate-500 uppercase">Estado Vigencia</span>
                            <strong class="{{ $vigente ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ $vigente ? 'VIGENTE' : 'RECALIBRACIÓN VENCIDA' }}
                            </strong>
                        </div>
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                            <span class="block text-[10px] text-slate-500 uppercase">Autorizado Por</span>
                            <strong class="text-slate-900">{{ $sesion?->gerenteAutoriza?->name ?? 'Ing. Miguel Barrera' }}</strong>
                        </div>
                    </div>

                    @if($sesion && $sesion->mediciones->isNotEmpty())
                        <div>
                            <h3 class="font-bold uppercase text-[11px] tracking-wider text-slate-600 mb-2">
                                Resumen de Resultados de Calibración (GUM • k=2)
                            </h3>
                            <div class="overflow-x-auto border border-slate-200 rounded-xl">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-slate-900 text-white">
                                            <th class="py-2 px-3">Sensor</th>
                                            <th class="py-2 px-3">Lote MRC</th>
                                            <th class="py-2 px-3 text-right">Patrón SI</th>
                                            <th class="py-2 px-3 text-right">Lectura Prom. (Lp)</th>
                                            <th class="py-2 px-3 text-right">Error Prom.</th>
                                            <th class="py-2 px-3 text-right bg-emerald-900">±U (k=2)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-200 font-mono">
                                        @foreach($sesion->mediciones->sortBy(fn($m) => $m->sensorConfig->orden_canal) as $m)
                                            @php $dec = $m->sensorConfig->decimales_reporte; @endphp
                                            <tr>
                                                <td class="py-2 px-3 font-sans font-bold text-slate-900">
                                                    {{ $m->sensorConfig->nombre_sensor }}
                                                    <span class="text-[10px] font-normal text-slate-500">({{ $m->sensorConfig->unidad_si }})</span>
                                                </td>
                                                <td class="py-2 px-3 text-slate-700">{{ $m->mrcComponente->cilindro->numero_lote }}</td>
                                                <td class="py-2 px-3 text-right">{{ $m->mrcComponente->valor_certificado }}</td>
                                                <td class="py-2 px-3 text-right font-bold">{{ number_format($m->lectura_promedio_lp, $dec) }}</td>
                                                <td class="py-2 px-3 text-right">
                                                    {{ $m->error_promedio >= 0 ? '+' : '' }}{{ number_format($m->error_promedio, $dec) }}
                                                </td>
                                                <td class="py-2 px-3 text-right font-bold text-emerald-800 bg-emerald-50/60">
                                                    ±{{ number_format($m->incertidumbre_expandida_u, 2) }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <div class="bg-slate-900 text-slate-300 rounded-xl p-4 font-mono text-[11px] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="truncate">
                            <span class="text-slate-500">SHA-256:</span>
                            <span class="text-emerald-400">{{ $certificado->hash_sha256 }}</span>
                        </div>
                        <a href="{{ url("/ordenes/{$certificado->folio_certificado}?tab=cert") }}"
                           class="shrink-0 font-sans font-bold text-xs px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-center">
                            Abrir Certificado Oficial
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </main>
</body>
</html>
