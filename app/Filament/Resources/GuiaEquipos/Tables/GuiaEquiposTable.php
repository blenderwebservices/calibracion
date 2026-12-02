<?php

namespace App\Filament\Resources\GuiaEquipos\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GuiaEquiposTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('marca')->label('Marca')->weight('bold')->searchable()->sortable(),
                TextColumn::make('modelo')->label('Modelo')->fontFamily('mono')->searchable()->sortable(),
                TextColumn::make('codigo_acceso')->label('PIN / Acceso Técnico')->limit(32),
                TextColumn::make('flujo_recomendado_lpm')->label('Flujo Gas')->badge()->color('info'),
                TextColumn::make('tiempo_estabilizacion_seg')->label('Estabilización')->suffix(' s'),
                TextColumn::make('equipos_count')->label('Equipos')->counts('equipos')->badge()->color('success'),
                IconColumn::make('activo')->label('Activa')->boolean(),
            ])
            ->filters([])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
