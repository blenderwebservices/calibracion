<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvidenciaFotografica extends Model
{
    protected $table = 'evidencias_fotograficas';

    public const ETAPAS = [
        'RECEPCION' => 'Recepción (FM74.1_0)',
        'DIAGNOSTICO' => 'Diagnóstico (FM74.2_0)',
    ];

    protected $fillable = [
        'orden_id',
        'checklist_id',
        'etapa',
        'archivo_url',
        'descripcion',
    ];

    public function orden(): BelongsTo
    {
        return $this->belongsTo(OrdenServicio::class, 'orden_id');
    }

    public function checklist(): BelongsTo
    {
        return $this->belongsTo(ChecklistRecepcion::class, 'checklist_id');
    }
}
