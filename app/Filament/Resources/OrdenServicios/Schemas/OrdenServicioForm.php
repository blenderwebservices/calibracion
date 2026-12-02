<?php

namespace App\Filament\Resources\OrdenServicios\Schemas;

use App\Models\OrdenServicio;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrdenServicioForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Solicitud de Servicio (FA71.1_0)')
                    ->columns(3)
                    ->schema([
                        TextInput::make('folio_certificado')
                            ->label('Folio Certificado')
                            ->default(fn () => OrdenServicio::generarSiguienteFolio())
                            ->unique(ignoreRecord: true)
                            ->required(),
                        Select::make('estatus')
                            ->label('Estatus')
                            ->options(OrdenServicio::ESTATUS)
                            ->default('SOLICITUD')
                            ->required(),
                        DatePicker::make('fecha_solicitud')
                            ->label('Fecha Solicitud')
                            ->default(now()),
                        Select::make('cliente_id')
                            ->label('Cliente')
                            ->relationship('cliente', 'razon_social')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpan(2),
                        Select::make('condicion_pago')
                            ->label('Condición de Pago')
                            ->options([
                                'CONTADO' => 'Contado',
                                'CREDITO' => 'Crédito',
                                'ANTICIPO' => 'Anticipo',
                            ])
                            ->default('CREDITO')
                            ->required(),
                        Select::make('contacto_id')
                            ->label('Contacto Solicitante')
                            ->relationship('contacto', 'nombre')
                            ->searchable()
                            ->preload(),
                        Select::make('equipo_id')
                            ->label('Detector de Gas')
                            ->relationship('equipo', 'numero_serie')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->marca} {$record->modelo} — S/N {$record->numero_serie}")
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpan(2),
                    ]),
                Section::make('Requisitos de Medición y Capacidad (ISO/IEC 17025 §7.1)')
                    ->columns(2)
                    ->schema([
                        TextInput::make('magnitud_medir')
                            ->label('Magnitud a Medir')
                            ->default('Fracción de cantidad de sustancia'),
                        TextInput::make('metodo_solicitado')
                            ->label('Método Solicitado')
                            ->default('Método de comparación directa con MRC (CEM QU-012)'),
                        TextInput::make('alcance_requerido')->label('Alcance Requerido'),
                        TextInput::make('incertidumbre_requerida')->label('Incertidumbre Requerida'),
                        Toggle::make('cap_metodo')->label('¿Capacidad para aplicar método?')->default(true),
                        Toggle::make('cap_equipo')->label('¿Cuenta con equipo patrón MRC?')->default(true),
                        Toggle::make('cap_personal')->label('¿Personal competente disponible?')->default(true),
                        Toggle::make('cap_tiempo')->label('¿Dispone de tiempo suficiente?')->default(true),
                        Toggle::make('metodo_apropiado')->label('¿Método apropiado?')->default(true),
                        Toggle::make('requiere_subcontratacion')->label('¿Requiere subcontratación?')->default(false),
                        Toggle::make('existen_desviaciones')->label('¿Existen desviaciones?')->default(false),
                        Toggle::make('es_capaz')->label('Dictamen: Laboratorio Es Capaz'),
                        Toggle::make('servicio_aprobado')->label('Dictamen: Servicio Aprobado'),
                        Select::make('aprobado_por_id')
                            ->label('Aprobado por (Gerente Técnico)')
                            ->relationship('aprobadoPor', 'name'),
                        Textarea::make('observaciones_capacidad')
                            ->label('Observaciones de Capacidad')
                            ->columnSpan(2),
                    ]),
            ]);
    }
}
