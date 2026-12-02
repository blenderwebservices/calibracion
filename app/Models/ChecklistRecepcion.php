<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChecklistRecepcion extends Model
{
    protected $table = 'checklists_recepcion';

    protected $fillable = [
        'orden_id',
        'metodo_recepcion',
        'paqueteria_nombre',
        'numero_guia',
        'fecha_recepcion',
        'fecha_estimada_termino',
        'fecha_limite_resguardo',
        'ubicacion_almacen',
        'recibido_por_id',
        'recibido_por_nombre',
        'incluye_cargador',
        'incluye_baterias',
        'incluye_accesorios_cal',
        'incluye_certificado_anterior',
        'incluye_documentacion',
        'calibracion_vencida',
        'tornillos_completos',
        'buen_estado_carcasa',
        'equipo_enciende',
        'buen_estado_pantalla',
        'observaciones_recepcion',
        'elaborado_por_id',
        'aprobado_por_id',
    ];

    protected function casts(): array
    {
        return [
            'fecha_recepcion' => 'date',
            'fecha_estimada_termino' => 'date',
            'fecha_limite_resguardo' => 'date',
            'incluye_cargador' => 'boolean',
            'incluye_baterias' => 'boolean',
            'incluye_accesorios_cal' => 'boolean',
            'incluye_certificado_anterior' => 'boolean',
            'incluye_documentacion' => 'boolean',
            'calibracion_vencida' => 'boolean',
            'tornillos_completos' => 'boolean',
            'buen_estado_carcasa' => 'boolean',
            'equipo_enciende' => 'boolean',
            'buen_estado_pantalla' => 'boolean',
        ];
    }

    public function orden(): BelongsTo
    {
        return $this->belongsTo(OrdenServicio::class, 'orden_id');
    }

    public function recibidoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recibido_por_id');
    }

    public function evidencias(): HasMany
    {
        return $this->hasMany(EvidenciaFotografica::class, 'checklist_id');
    }
}
