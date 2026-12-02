<?php

namespace App\Filament\Resources\Cotizacions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CotizacionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Cotización Comercial Integrada (FA71.2_0)')
                    ->columns(3)
                    ->schema([
                        TextInput::make('numero_cotizacion')
                            ->label('No. Cotización')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->default(fn () => 'COT-'.now()->format('Y').'-'.str_pad((string) rand(100, 9999), 4, '0', STR_PAD_LEFT)),
                        Select::make('orden_id')
                            ->label('Orden de Servicio')
                            ->relationship('orden', 'folio_certificado')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('estatus')
                            ->label('Estatus')
                            ->options([
                                'PENDIENTE' => 'Pendiente de Aprobación',
                                'APROBADA' => 'Aprobada por Cliente',
                                'RECHAZADA' => 'Rechazada',
                            ])
                            ->default('PENDIENTE')
                            ->required(),
                        DatePicker::make('fecha_emision')->label('Fecha Emisión')->default(now())->required(),
                        TextInput::make('subtotal')->label('Subtotal MXN')->numeric()->prefix('$')->default(0),
                        TextInput::make('iva')->label('IVA (16%)')->numeric()->prefix('$')->default(0),
                        TextInput::make('total')->label('Total MXN')->numeric()->prefix('$')->default(0),
                        Textarea::make('notas')->label('Notas Comerciales')->columnSpan(2),
                    ]),
                Section::make('Partidas de Servicio / Refacciones')
                    ->schema([
                        Repeater::make('partidas')
                            ->label('Conceptos')
                            ->columns(4)
                            ->schema([
                                TextInput::make('concepto')->label('Concepto')->required()->columnSpan(2),
                                TextInput::make('cantidad')->label('Cant.')->numeric()->default(1)->required(),
                                TextInput::make('precioUnitario')->label('Precio Unit. (MXN)')->numeric()->prefix('$')->required(),
                            ]),
                    ]),
            ]);
    }
}
