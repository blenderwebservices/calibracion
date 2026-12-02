<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipo extends Model
{
    protected $table = 'equipos';

    protected $fillable = [
        'cliente_id',
        'descripcion',
        'marca',
        'modelo',
        'numero_serie',
        'id_interno_cliente',
        'tipo_equipo',
        'guia_equipo_id',
        'codigo_acceso_personalizado',
        'instrucciones_mantenimiento',
        'manual_url',
    ];

    public function guiaEquipo(): BelongsTo
    {
        return $this->belongsTo(GuiaEquipo::class, 'guia_equipo_id');
    }

    /**
     * Resuelve la guía técnica asignada explícitamente o por coincidencia de Marca + Modelo.
     */
    public function resolverGuiaTecnica(): ?GuiaEquipo
    {
        if ($this->guiaEquipo) {
            return $this->guiaEquipo;
        }

        return GuiaEquipo::whereRaw('LOWER(marca) = ?', [mb_strtolower((string) $this->marca)])
            ->whereRaw('LOWER(modelo) = ?', [mb_strtolower((string) $this->modelo)])
            ->first();
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function sensores(): HasMany
    {
        return $this->hasMany(EquipoSensorConfig::class, 'equipo_id')->orderBy('orden_canal');
    }

    public function ordenes(): HasMany
    {
        return $this->hasMany(OrdenServicio::class, 'equipo_id');
    }

    public function getEtiquetaCompletaAttribute(): string
    {
        return "{$this->marca} {$this->modelo} (S/N {$this->numero_serie})";
    }
}
