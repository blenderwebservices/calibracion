<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MrcComponente extends Model
{
    protected $table = 'mrc_componentes';

    protected $fillable = [
        'cilindro_mrc_id',
        'gas_analito',
        'analito_key',
        'unidad_si',
        'valor_certificado',
        'incertidumbre_expandida',
        'factor_k',
    ];

    protected function casts(): array
    {
        return [
            'valor_certificado' => 'float',
            'incertidumbre_expandida' => 'float',
            'factor_k' => 'float',
        ];
    }

    public function cilindro(): BelongsTo
    {
        return $this->belongsTo(CilindroMrc::class, 'cilindro_mrc_id');
    }
}
