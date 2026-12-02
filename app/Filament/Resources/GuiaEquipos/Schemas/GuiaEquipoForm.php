<?php

namespace App\Filament\Resources\GuiaEquipos\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GuiaEquipoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificación del Modelo de Detector')
                    ->columns(3)
                    ->schema([
                        TextInput::make('marca')->label('Marca')->required()->placeholder('GMI, MSA, BW Honeywell, Dräger'),
                        TextInput::make('modelo')->label('Modelo')->required()->placeholder('GS700, ALTAIR 4XR'),
                        Toggle::make('activo')->label('Guía Activa')->default(true),
                        TextInput::make('titulo')
                            ->label('Título de la Guía')
                            ->required()
                            ->columnSpan(3)
                            ->placeholder('Guía de Modo Mantenimiento y Calibración — GMI GS700'),
                    ]),

                Section::make('Parámetros de Acceso Técnico y Gas Patrón')
                    ->columns(3)
                    ->schema([
                        TextInput::make('codigo_acceso')
                            ->label('Código / PIN / Combinación de Botones')
                            ->placeholder('Ej: PIN 1234 • [MENÚ] + [ENTER] 3 s'),
                        TextInput::make('flujo_recomendado_lpm')
                            ->label('Flujo Recomendado (L/min)')
                            ->placeholder('Ej: 0.5 L/min (Regulador a demanda)'),
                        TextInput::make('tiempo_estabilizacion_seg')
                            ->label('Tiempo Estabilización (seg)')
                            ->numeric()
                            ->default(60)
                            ->suffix('s'),
                        TextInput::make('manual_url')
                            ->label('URL del Manual Oficial / Datasheet')
                            ->url()
                            ->columnSpan(3),
                    ]),

                Section::make('Paso a Paso: Ingreso a Modo Mantenimiento / Servicio')
                    ->description('Secuencia exacta de botones, PIN y navegación de menú técnico.')
                    ->schema([
                        Repeater::make('pasos_modo_mantenimiento')
                            ->label('Pasos para Modo Mantenimiento')
                            ->addActionLabel('Agregar paso')
                            ->schema([
                                Textarea::make('paso')
                                    ->label('Instrucción')
                                    ->rows(2)
                                    ->required(),
                            ])
                            ->defaultItems(1),
                    ]),

                Section::make('Paso a Paso: Procedimiento de Calibración (Cero / Span)')
                    ->description('Instrucciones para ajuste Cero, aplicación de MRC y verificación.')
                    ->schema([
                        Repeater::make('pasos_calibracion')
                            ->label('Pasos de Calibración')
                            ->addActionLabel('Agregar paso')
                            ->schema([
                                Textarea::make('paso')
                                    ->label('Instrucción')
                                    ->rows(2)
                                    ->required(),
                            ])
                            ->defaultItems(1),
                    ]),

                Section::make('Advertencias Técnicas y Precauciones')
                    ->schema([
                        Textarea::make('advertencias')
                            ->label('Advertencias de Seguridad / Operación')
                            ->rows(3)
                            ->placeholder('Ej: Utilizar regulador de flujo a demanda para equipos con bomba integrada...'),
                    ]),
            ]);
    }
}
