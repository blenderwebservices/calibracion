<?php

namespace App\Filament\Resources\Equipos\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EquiposTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('numero_serie')->label('No. Serie')->fontFamily('mono')->weight('bold')->searchable(),
                TextColumn::make('marca')->label('Marca')->searchable()->sortable(),
                TextColumn::make('modelo')->label('Modelo')->searchable(),
                TextColumn::make('tipo_equipo')->label('Tipo')->badge()->color('info'),
                TextColumn::make('cliente.razon_social')->label('Cliente')->searchable()->limit(28),
                TextColumn::make('guiaEquipo.modelo')
                    ->label('Guía Técnica')
                    ->badge()
                    ->color('success')
                    ->formatStateUsing(fn ($state, $record) => $record->guiaEquipo ? "✓ {$record->guiaEquipo->marca} {$record->guiaEquipo->modelo}" : 'Sin guía')
                    ->default('Sin guía'),
                TextColumn::make('sensores_count')->label('Sensores')->counts('sensores')->badge()->color('primary'),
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
