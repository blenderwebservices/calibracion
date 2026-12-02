<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GuiaEquipo extends Model
{
    protected $table = 'guias_equipos';

    protected $fillable = [
        'marca',
        'modelo',
        'titulo',
        'codigo_acceso',
        'flujo_recomendado_lpm',
        'tiempo_estabilizacion_seg',
        'pasos_modo_mantenimiento',
        'pasos_calibracion',
        'advertencias',
        'manual_url',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'tiempo_estabilizacion_seg' => 'integer',
            'pasos_modo_mantenimiento' => 'array',
            'pasos_calibracion' => 'array',
            'activo' => 'boolean',
        ];
    }

    public function equipos(): HasMany
    {
        return $this->hasMany(Equipo::class, 'guia_equipo_id');
    }
}
