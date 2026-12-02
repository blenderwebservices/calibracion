<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $table = 'clientes';

    protected $fillable = [
        'numero_cliente',
        'razon_social',
        'rfc',
        'calle_numero',
        'colonia',
        'municipio_delegacion',
        'estado',
        'codigo_postal',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function contactos(): HasMany
    {
        return $this->hasMany(ContactoCliente::class, 'cliente_id');
    }

    public function equipos(): HasMany
    {
        return $this->hasMany(Equipo::class, 'cliente_id');
    }

    public function ordenes(): HasMany
    {
        return $this->hasMany(OrdenServicio::class, 'cliente_id');
    }

    public function getDireccionCompletaAttribute(): string
    {
        return collect([
            $this->calle_numero,
            $this->colonia ? "Col. {$this->colonia}" : null,
            $this->municipio_delegacion,
            $this->estado,
            $this->codigo_postal ? "C.P. {$this->codigo_postal}" : null,
        ])->filter()->implode(', ');
    }
}
