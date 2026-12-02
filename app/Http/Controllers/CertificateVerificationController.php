<?php

namespace App\Http\Controllers;

use App\Models\CertificadoEmitido;
use App\Services\CertificateService;
use Illuminate\View\View;

class CertificateVerificationController extends Controller
{
    public function verify(string $folio): View
    {
        $certificado = CertificadoEmitido::with([
            'orden.cliente',
            'orden.contacto',
            'orden.equipo',
            'orden.sesionCalibracion.mediciones.sensorConfig',
            'orden.sesionCalibracion.mediciones.mrcComponente.cilindro',
            'orden.sesionCalibracion.tecnico',
            'orden.sesionCalibracion.gerenteAutoriza',
        ])->where('folio_certificado', $folio)->first();

        $qrSvg = $certificado
            ? app(CertificateService::class)->generateQrSvg(url("/verify/{$certificado->folio_certificado}"))
            : null;

        return view('lims.verify', [
            'folio' => $folio,
            'certificado' => $certificado,
            'qrSvg' => $qrSvg,
        ]);
    }
}
