<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CilindroMrc extends Model
{
    protected $table = 'cilindros_mrc';

    protected $fillable = [
        'marca',
        'numero_lote',
        'fecha_caducidad',
        'trazabilidad',
        'certificado_mrc_url',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'fecha_caducidad' => 'date',
            'activo' => 'boolean',
        ];
    }

    public function componentes(): HasMany
    {
        return $this->hasMany(MrcComponente::class, 'cilindro_mrc_id');
    }

    public function estaVencido(?Carbon $fechaReferencia = null): bool
    {
        $ref = ($fechaReferencia ?? now())->startOfDay();

        return $this->fecha_caducidad !== null && $this->fecha_caducidad->startOfDay()->lessThanOrEqualTo($ref);
    }

    public function vencePronto(int $dias = 30, ?Carbon $fechaReferencia = null): bool
    {
        if ($this->estaVencido($fechaReferencia) || $this->fecha_caducidad === null) {
            return false;
        }

        $ref = ($fechaReferencia ?? now())->startOfDay();

        return $ref->diffInDays($this->fecha_caducidad->startOfDay(), false) <= $dias;
    }

    public function getEstatusVigenciaAttribute(): string
    {
        if ($this->estaVencido()) {
            return 'CADUCADO';
        }
        if ($this->vencePronto(30)) {
            return 'POR_VENCER';
        }

        return 'VIGENTE';
    }
}
