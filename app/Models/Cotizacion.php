<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cotizacion extends Model
{
    protected $table = 'cotizaciones';

    protected $fillable = [
        'orden_id',
        'numero_cotizacion',
        'fecha_emision',
        'partidas',
        'subtotal',
        'iva',
        'total',
        'estatus',
        'notas',
        'pdf_url',
        'creado_por_id',
    ];

    protected function casts(): array
    {
        return [
            'fecha_emision' => 'date',
            'partidas' => 'array',
            'subtotal' => 'float',
            'iva' => 'float',
            'total' => 'float',
        ];
    }

    public function orden(): BelongsTo
    {
        return $this->belongsTo(OrdenServicio::class, 'orden_id');
    }

    public function creadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por_id');
    }

    public function recalcularTotales(): void
    {
        $partidas = $this->partidas ?? [];
        $subtotal = 0.0;
        foreach ($partidas as $p) {
            $subtotal += ((float) ($p['cantidad'] ?? 0)) * ((float) ($p['precioUnitario'] ?? $p['precio_unitario'] ?? 0));
        }
        $this->subtotal = round($subtotal, 2);
        $this->iva = round($subtotal * 0.16, 2);
        $this->total = round($this->subtotal + $this->iva, 2);
    }
}
