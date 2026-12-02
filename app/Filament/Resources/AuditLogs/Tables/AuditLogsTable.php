<?php

namespace App\Filament\Resources\AuditLogs\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AuditLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('fecha_evento')->label('Fecha / Hora')->dateTime('Y-m-d H:i:s')->sortable(),
                TextColumn::make('accion')
                    ->label('Acción')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'EMIT', 'APPROVE' => 'success',
                        'LOCK', 'ETL_IMPORT' => 'info',
                        'UPDATE' => 'warning',
                        'DELETE' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('tabla_afectada')->label('Tabla')->fontFamily('mono')->searchable(),
                TextColumn::make('registro_id')->label('ID Reg.')->fontFamily('mono'),
                TextColumn::make('usuario.name')->label('Usuario')->default('Sistema'),
                TextColumn::make('datos_nuevos')
                    ->label('Detalle')
                    ->formatStateUsing(fn ($state) => is_array($state) ? json_encode($state, JSON_UNESCAPED_UNICODE) : (string) $state)
                    ->limit(60),
            ])
            ->filters([])
            ->recordActions([])
            ->toolbarActions([]);
    }
}
