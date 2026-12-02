<?php

namespace App\Filament\Resources\CilindroMrcs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CilindroMrcsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('marca')->label('Marca')->weight('bold')->searchable(),
                TextColumn::make('numero_lote')->label('No. Lote')->fontFamily('mono')->searchable()->sortable(),
                TextColumn::make('trazabilidad')->label('Trazabilidad'),
                TextColumn::make('componentes_count')->label('Gases')->counts('componentes')->badge()->color('info'),
                TextColumn::make('fecha_caducidad')->label('Caducidad')->date('Y-m-d')->sortable(),
                TextColumn::make('estatus_vigencia')
                    ->label('Vigencia')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'VIGENTE' => 'success',
                        'POR_VENCER' => 'warning',
                        'CADUCADO' => 'danger',
                        default => 'gray',
                    }),
                IconColumn::make('activo')->label('Activo')->boolean(),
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
