<?php

namespace App\Filament\Widgets;

use App\Models\OrdenServicio;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class OrdenesRecientesWidget extends TableWidget
{
    protected static ?string $heading = 'Órdenes de Servicio Recientes';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                OrdenServicio::query()->with(['cliente', 'equipo'])->latest()
            )
            ->columns([
                TextColumn::make('folio_certificado')
                    ->label('Folio')
                    ->fontFamily('mono')
                    ->weight('bold')
                    ->searchable(),
                TextColumn::make('cliente.razon_social')
                    ->label('Cliente')
                    ->limit(36)
                    ->searchable(),
                TextColumn::make('equipo.marca')
                    ->label('Equipo')
                    ->formatStateUsing(fn ($record) => "{$record->equipo->marca} {$record->equipo->modelo} (S/N {$record->equipo->numero_serie})"),
                TextColumn::make('estatus')
                    ->label('Estatus')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'CERTIFICADO_EMITIDO', 'ENTREGADO' => 'success',
                        'EN_DIAGNOSTICO', 'APROBADO_CALIBRACION', 'EN_REVISION' => 'info',
                        'COTIZADO', 'SOLICITUD', 'RECEPCIONADO' => 'warning',
                        'RECHAZADO' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('fecha_solicitud')
                    ->label('Fecha')
                    ->date('Y-m-d'),
            ])
            ->recordActions([
                Action::make('workbench')
                    ->label('Abrir Mesa LIMS')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn (OrdenServicio $record): string => url("/ordenes/{$record->folio_certificado}")),
            ]);
    }
}
