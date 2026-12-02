<?php

namespace App\Filament\Resources\Clientes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ClienteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificación Fiscal (BD1)')
                    ->columns(3)
                    ->schema([
                        TextInput::make('numero_cliente')
                            ->label('No. de Cliente')
                            ->unique(ignoreRecord: true)
                            ->maxLength(30),
                        TextInput::make('razon_social')
                            ->label('Razón Social')
                            ->required()
                            ->columnSpan(2)
                            ->maxLength(255),
                        TextInput::make('rfc')
                            ->label('RFC (SAT)')
                            ->maxLength(20),
                        Toggle::make('activo')
                            ->label('Cliente Activo')
                            ->default(true),
                    ]),
                Section::make('Dirección Fiscal')
                    ->columns(2)
                    ->schema([
                        TextInput::make('calle_numero')
                            ->label('Calle y número')
                            ->columnSpan(2)
                            ->maxLength(255),
                        TextInput::make('colonia')->label('Colonia')->maxLength(150),
                        TextInput::make('municipio_delegacion')->label('Municipio / Delegación')->maxLength(150),
                        TextInput::make('estado')->label('Estado')->maxLength(100),
                        TextInput::make('codigo_postal')->label('Código Postal')->maxLength(15),
                    ]),
            ]);
    }
}
