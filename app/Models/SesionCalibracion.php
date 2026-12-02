<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SesionCalibracion extends Model
{
    protected $table = 'sesiones_calibracion';

    protected $fillable = [
        'orden_id',
        'fecha_diagnostico',
        'fecha_calibracion',
        'temp_inicial_c',
        'humedad_inicial_pct',
        'presion_inicial_hpa',
        'temp_final_c',
        'humedad_final_pct',
        'presion_final_hpa',
        'requiere_correccion_externa',
        'requiere_correccion_interna',
        'observaciones_diagnostico',
        'bloqueada',
        'tecnico_id',
        'supervisor_id',
        'gerente_autoriza_id',
        'fecha_autorizacion',
    ];

    protected function casts(): array
    {
        return [
            'fecha_diagnostico' => 'date',
            'fecha_calibracion' => 'date',
            'temp_inicial_c' => 'float',
            'humedad_inicial_pct' => 'float',
            'presion_inicial_hpa' => 'float',
            'temp_final_c' => 'float',
            'humedad_final_pct' => 'float',
            'presion_final_hpa' => 'float',
            'requiere_correccion_externa' => 'boolean',
            'requiere_correccion_interna' => 'boolean',
            'bloqueada' => 'boolean',
            'fecha_autorizacion' => 'datetime',
        ];
    }

    public function orden(): BelongsTo
    {
        return $this->belongsTo(OrdenServicio::class, 'orden_id');
    }

    public function tecnico(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tecnico_id');
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function gerenteAutoriza(): BelongsTo
    {
        return $this->belongsTo(User::class, 'gerente_autoriza_id');
    }

    public function mediciones(): HasMany
    {
        return $this->hasMany(MedicionCanal::class, 'sesion_id');
    }

    public function getTempPromedioAttribute(): float
    {
        return round(($this->temp_inicial_c + $this->temp_final_c) / 2, 1);
    }

    public function getHumedadPromedioAttribute(): float
    {
        return round(($this->humedad_inicial_pct + $this->humedad_final_pct) / 2, 1);
    }

    public function getPresionPromedioAttribute(): float
    {
        return round(($this->presion_inicial_hpa + $this->presion_final_hpa) / 2, 1);
    }
}
