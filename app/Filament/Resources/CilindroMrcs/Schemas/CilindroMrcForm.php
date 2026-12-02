<?php

namespace App\Filament\Resources\CilindroMrcs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CilindroMrcForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Material de Referencia Certificado (MRC)')
                    ->columns(2)
                    ->schema([
                        TextInput::make('marca')->label('Marca')->required()->default('LINDE'),
                        TextInput::make('numero_lote')->label('Número de Lote')->required(),
                        DatePicker::make('fecha_caducidad')->label('Fecha de Caducidad')->required(),
                        TextInput::make('trazabilidad')->label('Trazabilidad Metrológica')->default('CENAM')->required(),
                        TextInput::make('certificado_mrc_url')->label('URL / Referencia Certificado MRC')->columnSpan(2),
                        Toggle::make('activo')->label('Activo en Inventario')->default(true),
                    ]),
            ]);
    }
}
