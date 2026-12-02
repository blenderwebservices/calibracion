<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipoSensorConfig extends Model
{
    protected $table = 'equipo_sensores_config';

    protected $fillable = [
        'equipo_id',
        'orden_canal',
        'nombre_sensor',
        'analito',
        'unidad_lectura_equipo',
        'unidad_si',
        'resolucion',
        'decimales_reporte',
        'tiene_conversion_lel',
        'factor_conversion',
        'usar_factor_student',
    ];

    protected function casts(): array
    {
        return [
            'orden_canal' => 'integer',
            'resolucion' => 'float',
            'decimales_reporte' => 'integer',
            'tiene_conversion_lel' => 'boolean',
            'factor_conversion' => 'float',
            'usar_factor_student' => 'boolean',
        ];
    }

    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'equipo_id');
    }
}
