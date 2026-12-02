<?php

namespace App\Filament\Resources\Cotizacions\Tables;

use App\Models\Cotizacion;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CotizacionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('numero_cotizacion')->label('No. Cotización')->fontFamily('mono')->weight('bold')->searchable(),
                TextColumn::make('orden.folio_certificado')->label('Folio Orden')->fontFamily('mono')->searchable(),
                TextColumn::make('orden.cliente.razon_social')->label('Cliente')->limit(30),
                TextColumn::make('total')->label('Total MXN')->money('MXN')->sortable(),
                TextColumn::make('estatus')
                    ->label('Estatus')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'APROBADA' => 'success',
                        'PENDIENTE' => 'warning',
                        'RECHAZADA' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('fecha_emision')->label('Emisión')->date('Y-m-d'),
            ])
            ->filters([])
            ->recordActions([
                Action::make('aprobar')
                    ->label('Aprobar')
                    ->icon(Heroicon::OutlinedCheck)
                    ->color('success')
                    ->visible(fn (Cotizacion $record): bool => $record->estatus !== 'APROBADA')
                    ->action(function (Cotizacion $record): void {
                        $record->update(['estatus' => 'APROBADA']);
                        $record->orden?->update(['estatus' => 'APROBADO_CALIBRACION']);
                        Notification::make()->title("Cotización {$record->numero_cotizacion} aprobada")->success()->send();
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
