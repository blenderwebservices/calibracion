<?php

namespace App\Filament\Widgets;

use App\Models\CilindroMrc;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class MrcVigenciaWidget extends TableWidget
{
    protected static ?string $heading = 'Control de Caducidad — Cilindros Patrón (MRC / CENAM)';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                CilindroMrc::query()->withCount('componentes')->orderBy('fecha_caducidad')
            )
            ->columns([
                TextColumn::make('marca')->label('Marca')->weight('bold'),
                TextColumn::make('numero_lote')->label('No. Lote')->fontFamily('mono'),
                TextColumn::make('trazabilidad')->label('Trazabilidad'),
                TextColumn::make('componentes_count')->label('Analitos'),
                TextColumn::make('fecha_caducidad')
                    ->label('Caducidad')
                    ->date('Y-m-d')
                    ->sortable(),
                TextColumn::make('estatus_vigencia')
                    ->label('Vigencia ISO 17025')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'VIGENTE' => 'success',
                        'POR_VENCER' => 'warning',
                        'CADUCADO' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'VIGENTE' => 'Vigente',
                        'POR_VENCER' => 'Por vencer (<30 días)',
                        'CADUCADO' => 'BLOQUEADO (Caducado)',
                        default => $state,
                    }),
            ]);
    }
}
