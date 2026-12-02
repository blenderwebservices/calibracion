<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicionCanal extends Model
{
    protected $table = 'mediciones_canal';

    protected $fillable = [
        'sesion_id',
        'sensor_config_id',
        'mrc_componente_id',
        'lectura_diagnostico_cruda',
        'lectura_diagnostico_si',
        'error_inicial',
        'l1_cruda',
        'l2_cruda',
        'l3_cruda',
        'l1_si',
        'l2_si',
        'l3_si',
        'lectura_promedio_lp',
        'error_promedio',
        'u_mrc',
        'u_repetibilidad',
        'u_resolucion',
        'contribucion_mrc_pct',
        'contribucion_rep_pct',
        'contribucion_res_pct',
        'incertidumbre_combinada_uc',
        'factor_k',
        'incertidumbre_expandida_u',
    ];

    protected function casts(): array
    {
        return [
            'lectura_diagnostico_cruda' => 'float',
            'lectura_diagnostico_si' => 'float',
            'error_inicial' => 'float',
            'l1_cruda' => 'float',
            'l2_cruda' => 'float',
            'l3_cruda' => 'float',
            'l1_si' => 'float',
            'l2_si' => 'float',
            'l3_si' => 'float',
            'lectura_promedio_lp' => 'float',
            'error_promedio' => 'float',
            'u_mrc' => 'float',
            'u_repetibilidad' => 'float',
            'u_resolucion' => 'float',
            'contribucion_mrc_pct' => 'float',
            'contribucion_rep_pct' => 'float',
            'contribucion_res_pct' => 'float',
            'incertidumbre_combinada_uc' => 'float',
            'factor_k' => 'float',
            'incertidumbre_expandida_u' => 'float',
        ];
    }

    public function sesion(): BelongsTo
    {
        return $this->belongsTo(SesionCalibracion::class, 'sesion_id');
    }

    public function sensorConfig(): BelongsTo
    {
        return $this->belongsTo(EquipoSensorConfig::class, 'sensor_config_id');
    }

    public function mrcComponente(): BelongsTo
    {
        return $this->belongsTo(MrcComponente::class, 'mrc_componente_id');
    }
}
