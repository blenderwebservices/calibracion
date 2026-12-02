<?php

namespace App\Filament\Resources\Equipos\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EquipoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificación del Detector de Gas')
                    ->columns(2)
                    ->schema([
                        Select::make('cliente_id')
                            ->label('Cliente Propietario')
                            ->relationship('cliente', 'razon_social')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpan(2),
                        TextInput::make('descripcion')
                            ->label('Descripción')
                            ->default('Detector multigas')
                            ->required(),
                        Select::make('tipo_equipo')
                            ->label('Tipo de Equipo')
                            ->options([
                                'PORTATIL' => 'Portátil',
                                'FIJO' => 'Fijo',
                            ])
                            ->default('PORTATIL')
                            ->required(),
                        TextInput::make('marca')->label('Marca')->required()->placeholder('GMI, MSA, BW, Dräger'),
                        TextInput::make('modelo')->label('Modelo')->required()->placeholder('GS700'),
                        TextInput::make('numero_serie')->label('Número de Serie')->required(),
                        TextInput::make('id_interno_cliente')->label('ID Interno del Cliente'),
                    ]),

                Section::make('Guía e Instrucciones de Modo Mantenimiento y Calibración')
                    ->description('Asigna una guía técnica por Marca/Modelo y añade notas o PIN específicos para esta unidad.')
                    ->columns(2)
                    ->schema([
                        Select::make('guia_equipo_id')
                            ->label('Guía Técnica por Marca / Modelo')
                            ->relationship('guiaEquipo', 'titulo')
                            ->searchable()
                            ->preload()
                            ->columnSpan(2)
                            ->helperText('Si se deja vacío, el sistema buscará automáticamente una guía que coincida con la Marca y Modelo.'),
                        TextInput::make('codigo_acceso_personalizado')
                            ->label('PIN / Código Personalizado de esta Unidad')
                            ->placeholder('Dejar vacío para usar el PIN por defecto de la guía'),
                        TextInput::make('manual_url')
                            ->label('URL de Manual Específico (opcional)')
                            ->url()
                            ->placeholder('https://...'),
                        Textarea::make('instrucciones_mantenimiento')
                            ->label('Instrucciones / Notas Específicas de Mantenimiento para este Equipo')
                            ->rows(4)
                            ->columnSpan(2)
                            ->placeholder('Ej: Secuencia particular de botones, adaptador de calibración requerido, particularidades de bomba o sensores...'),
                    ]),
            ]);
    }
}
