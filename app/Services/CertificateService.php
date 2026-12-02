<?php

namespace App\Services;

use App\Models\CertificadoEmitido;
use App\Models\OrdenServicio;
use App\Models\User;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Str;

class CertificateService
{
    public function emitForOrder(OrdenServicio $orden, ?User $usuario = null): CertificadoEmitido
    {
        $orden->load(['cliente', 'equipo', 'sesionCalibracion.mediciones.sensorConfig', 'sesionCalibracion.mediciones.mrcComponente.cilindro']);

        $fechaCalibracion = $orden->sesionCalibracion?->fecha_calibracion ?? now();
        $fechaEmision = now()->toDateString();
        $fechaProxima = $fechaCalibracion->copy()->addDays(365)->toDateString();

        $payload = [
            'folio' => $orden->folio_certificado,
            'cliente' => $orden->cliente?->razon_social,
            'rfc' => $orden->cliente?->rfc,
            'equipo' => $orden->equipo?->marca.' '.$orden->equipo?->modelo.' '.$orden->equipo?->numero_serie,
            'fecha_calibracion' => $fechaCalibracion->toDateString(),
            'mediciones' => $orden->sesionCalibracion?->mediciones->map(fn ($m) => [
                'sensor' => $m->sensorConfig?->nombre_sensor,
                'lote' => $m->mrcComponente?->cilindro?->numero_lote,
                'lp' => round((float) $m->lectura_promedio_lp, 6),
                'error' => round((float) $m->error_promedio, 6),
                'u' => round((float) $m->incertidumbre_expandida_u, 6),
            ])->values()->all() ?? [],
        ];

        $hash = hash('sha256', json_encode($payload, JSON_UNESCAPED_UNICODE));

        $certificado = CertificadoEmitido::updateOrCreate(
            ['orden_id' => $orden->id],
            [
                'folio_certificado' => $orden->folio_certificado,
                'fecha_emision' => $fechaEmision,
                'fecha_proxima_sugerida' => $fechaProxima,
                'hash_sha256' => $hash,
                'codigo_qr_token' => $orden->certificado?->codigo_qr_token ?? (string) Str::uuid(),
                'emitido_por_id' => $usuario?->id,
                'emitido_en' => now(),
            ]
        );

        $orden->update(['estatus' => 'CERTIFICADO_EMITIDO']);
        if ($orden->sesionCalibracion) {
            $orden->sesionCalibracion->update([
                'bloqueada' => true,
                'gerente_autoriza_id' => $usuario?->id ?? $orden->sesionCalibracion->gerente_autoriza_id,
                'fecha_autorizacion' => now(),
            ]);
        }

        app(AuditLoggerService::class)->log(
            tabla: 'certificados_emitidos',
            registroId: $certificado->id,
            accion: 'EMIT',
            usuarioId: $usuario?->id,
            datosNuevos: [
                'folio' => $certificado->folio_certificado,
                'hash_sha256' => $hash,
                'fecha_proxima_sugerida' => $fechaProxima,
            ]
        );

        return $certificado;
    }

    public function generateQrSvg(string $url): string
    {
        $options = new QROptions([
            'outputType' => QROutputInterface::MARKUP_SVG,
            'eccLevel' => EccLevel::M,
            'outputBase64' => false,
            'addQuietzone' => true,
            'quietzoneSize' => 2,
            'svgAddXmlHeader' => false,
        ]);

        return (new QRCode($options))->render($url);
    }
}
