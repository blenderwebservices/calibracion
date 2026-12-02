<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditLoggerService
{
    public function log(
        string $tabla,
        int $registroId,
        string $accion,
        ?int $usuarioId = null,
        ?array $datosAnteriores = null,
        ?array $datosNuevos = null
    ): AuditLog {
        return AuditLog::create([
            'tabla_afectada' => $tabla,
            'registro_id' => $registroId,
            'accion' => strtoupper($accion),
            'usuario_id' => $usuarioId ?? Auth::id(),
            'datos_anteriores' => $datosAnteriores,
            'datos_nuevos' => $datosNuevos,
            'fecha_evento' => now(),
        ]);
    }
}
