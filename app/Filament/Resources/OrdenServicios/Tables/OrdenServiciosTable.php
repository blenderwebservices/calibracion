<?php

namespace App\Filament\Resources\OrdenServicios\Tables;

use App\Models\OrdenServicio;
use App\Services\AuditLoggerService;
use App\Services\CertificateService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class OrdenServiciosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('folio_certificado')
                    ->label('Folio')
                    ->fontFamily('mono')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('cliente.razon_social')
                    ->label('Cliente')
                    ->searchable()
                    ->limit(32),
                TextColumn::make('equipo.numero_serie')
                    ->label('Detector')
                    ->formatStateUsing(fn ($record) => "{$record->equipo->marca} {$record->equipo->modelo} (S/N {$record->equipo->numero_serie})")
                    ->searchable(),
                TextColumn::make('condicion_pago')
                    ->label('Pago')
                    ->badge()
                    ->color('gray'),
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
                IconColumn::make('servicio_aprobado')
                    ->label('Aprobado')
                    ->boolean(),
                TextColumn::make('fecha_solicitud')
                    ->label('Solicitud')
                    ->date('Y-m-d')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('estatus')
                    ->label('Estatus')
                    ->options(OrdenServicio::ESTATUS),
            ])
            ->recordActions([
                Action::make('workbench')
                    ->label('Mesa LIMS')
                    ->icon(Heroicon::OutlinedBeaker)
                    ->color('primary')
                    ->url(fn (OrdenServicio $record): string => url("/ordenes/{$record->folio_certificado}")),
                Action::make('aprobar')
                    ->label('Aprobar')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->visible(fn (OrdenServicio $record): bool => ! $record->servicio_aprobado)
                    ->requiresConfirmation()
                    ->action(function (OrdenServicio $record): void {
                        $record->update([
                            'es_capaz' => true,
                            'servicio_aprobado' => true,
                            'estatus' => 'APROBADO_CALIBRACION',
                            'aprobado_por_id' => Auth::id(),
                            'fecha_aprobacion_solicitud' => now(),
                        ]);
                        app(AuditLoggerService::class)->log('ordenes_servicio', $record->id, 'APPROVE', Auth::id(), null, ['servicio_aprobado' => true]);
                        Notification::make()->title("Orden {$record->folio_certificado} aprobada por Gerencia Técnica")->success()->send();
                    }),
                Action::make('emitir_certificado')
                    ->label('Emitir Cert.')
                    ->icon(Heroicon::OutlinedDocumentCheck)
                    ->color('info')
                    ->visible(fn (OrdenServicio $record): bool => $record->sesionCalibracion !== null)
                    ->requiresConfirmation()
                    ->action(function (OrdenServicio $record): void {
                        app(CertificateService::class)->emitForOrder($record, Auth::user());
                        Notification::make()->title("Certificado {$record->folio_certificado} emitido con QR y SHA-256")->success()->send();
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
