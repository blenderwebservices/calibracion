<?php

namespace App\Filament\Resources\Equipos\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SensoresRelationManager extends RelationManager
{
    protected static string $relationship = 'sensores';

    protected static ?string $title = 'Configuración de Canales / Sensores';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('orden_canal')->label('Canal #')->numeric()->required()->default(1),
                TextInput::make('nombre_sensor')->label('Nombre Sensor')->required()->placeholder('EX %VOL, O₂, H₂S, CO'),
                TextInput::make('analito')->label('Gas Analito')->placeholder('CH4 (Metano)'),
                TextInput::make('unidad_lectura_equipo')->label('Unidad Equipo')->required()->placeholder('%LEL, %VOL, ppm'),
                TextInput::make('unidad_si')->label('Unidad SI')->required()->placeholder('cmol·mol⁻¹, µmol·mol⁻¹'),
                TextInput::make('resolucion')->label('Resolución')->numeric()->step('0.0001')->required()->default(1),
                TextInput::make('decimales_reporte')->label('Decimales Reporte')->numeric()->required()->default(0),
                Toggle::make('tiene_conversion_lel')->label('Conversión %LEL → SI')->default(false),
                TextInput::make('factor_conversion')->label('Factor Conversión')->numeric()->step('0.00000001')->default(1),
                Toggle::make('usar_factor_student')->label('Usar factor t-Student (1.32)')->default(false),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nombre_sensor')
            ->columns([
                TextColumn::make('orden_canal')->label('#')->sortable(),
                TextColumn::make('nombre_sensor')->label('Sensor')->weight('bold'),
                TextColumn::make('unidad_lectura_equipo')->label('Unidad Eq.'),
                TextColumn::make('unidad_si')->label('Unidad SI'),
                TextColumn::make('resolucion')->label('Resolución')->fontFamily('mono'),
                IconColumn::make('tiene_conversion_lel')->label('Conv. LEL')->boolean(),
                IconColumn::make('usar_factor_student')->label('t-Student')->boolean(),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
