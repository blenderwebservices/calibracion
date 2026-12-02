<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrdenServicio extends Model
{
    protected $table = 'ordenes_servicio';

    public const ESTATUS = [
        'SOLICITUD' => 'Solicitud',
        'RECEPCIONADO' => 'Recepcionado',
        'EN_DIAGNOSTICO' => 'En Diagnóstico',
        'COTIZADO' => 'Cotizado',
        'APROBADO_CALIBRACION' => 'Aprobado Calibración',
        'EN_REVISION' => 'En Revisión',
        'CERTIFICADO_EMITIDO' => 'Certificado Emitido',
        'RECHAZADO' => 'Rechazado',
        'ENTREGADO' => 'Entregado',
    ];

    protected $fillable = [
        'folio_certificado',
        'cliente_id',
        'contacto_id',
        'equipo_id',
        'estatus',
        'fecha_solicitud',
        'condicion_pago',
        'magnitud_medir',
        'metodo_solicitado',
        'alcance_requerido',
        'incertidumbre_requerida',
        'cap_metodo',
        'cap_equipo',
        'cap_personal',
        'cap_tiempo',
        'nueva_fecha_propuesta',
        'requiere_subcontratacion',
        'detalle_subcontratacion',
        'existen_desviaciones',
        'detalle_desviaciones',
        'metodo_apropiado',
        'observaciones_capacidad',
        'es_capaz',
        'servicio_aprobado',
        'aprobado_por_id',
        'fecha_aprobacion_solicitud',
    ];

    protected function casts(): array
    {
        return [
            'fecha_solicitud' => 'date',
            'nueva_fecha_propuesta' => 'date',
            'fecha_aprobacion_solicitud' => 'datetime',
            'cap_metodo' => 'boolean',
            'cap_equipo' => 'boolean',
            'cap_personal' => 'boolean',
            'cap_tiempo' => 'boolean',
            'requiere_subcontratacion' => 'boolean',
            'existen_desviaciones' => 'boolean',
            'metodo_apropiado' => 'boolean',
            'es_capaz' => 'boolean',
            'servicio_aprobado' => 'boolean',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function contacto(): BelongsTo
    {
        return $this->belongsTo(ContactoCliente::class, 'contacto_id');
    }

    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'equipo_id');
    }

    public function aprobadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'aprobado_por_id');
    }

    public function checklist(): HasOne
    {
        return $this->hasOne(ChecklistRecepcion::class, 'orden_id');
    }

    public function evidencias(): HasMany
    {
        return $this->hasMany(EvidenciaFotografica::class, 'orden_id');
    }

    public function cotizaciones(): HasMany
    {
        return $this->hasMany(Cotizacion::class, 'orden_id');
    }

    public function cotizacionPrincipal(): HasOne
    {
        return $this->hasOne(Cotizacion::class, 'orden_id')->latestOfMany();
    }

    public function sesionCalibracion(): HasOne
    {
        return $this->hasOne(SesionCalibracion::class, 'orden_id');
    }

    public function certificado(): HasOne
    {
        return $this->hasOne(CertificadoEmitido::class, 'orden_id');
    }

    public static function generarSiguienteFolio(): string
    {
        $prefix = now()->format('y');
        $ultimo = static::where('folio_certificado', 'like', "{$prefix}-%")
            ->orderByDesc('folio_certificado')
            ->value('folio_certificado');

        $consecutivo = 1;
        if ($ultimo && preg_match('/^\d{2}-(\d+)$/', $ultimo, $m)) {
            $consecutivo = ((int) $m[1]) + 1;
        }

        return sprintf('%s-%04d', $prefix, $consecutivo);
    }
}
