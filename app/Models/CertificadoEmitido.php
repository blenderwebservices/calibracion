<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CertificadoEmitido extends Model
{
    protected $table = 'certificados_emitidos';

    protected $fillable = [
        'orden_id',
        'folio_certificado',
        'fecha_emision',
        'fecha_proxima_sugerida',
        'hash_sha256',
        'codigo_qr_token',
        'pdf_final_url',
        'emitido_por_id',
        'emitido_en',
    ];

    protected function casts(): array
    {
        return [
            'fecha_emision' => 'date',
            'fecha_proxima_sugerida' => 'date',
            'emitido_en' => 'datetime',
        ];
    }

    public function orden(): BelongsTo
    {
        return $this->belongsTo(OrdenServicio::class, 'orden_id');
    }

    public function emitidoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'emitido_por_id');
    }
}
