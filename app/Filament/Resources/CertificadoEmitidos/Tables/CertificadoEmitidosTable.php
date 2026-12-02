<?php

namespace App\Filament\Resources\CertificadoEmitidos\Tables;

use App\Models\CertificadoEmitido;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CertificadoEmitidosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('folio_certificado')->label('Folio')->fontFamily('mono')->weight('bold')->searchable(),
                TextColumn::make('orden.cliente.razon_social')->label('Cliente')->limit(32)->searchable(),
                TextColumn::make('orden.equipo.numero_serie')->label('No. Serie')->fontFamily('mono'),
                TextColumn::make('fecha_emision')->label('Emisión')->date('Y-m-d')->sortable(),
                TextColumn::make('fecha_proxima_sugerida')->label('Próx. Calibración')->date('Y-m-d')->badge()->color('success'),
                TextColumn::make('hash_sha256')->label('Hash SHA-256')->fontFamily('mono')->limit(16)->copyable(),
            ])
            ->filters([])
            ->recordActions([
                Action::make('ver_certificado')
                    ->label('Ver / Imprimir')
                    ->icon(Heroicon::OutlinedPrinter)
                    ->url(fn (CertificadoEmitido $record): string => url("/ordenes/{$record->folio_certificado}?tab=cert")),
                Action::make('verificar_qr')
                    ->label('Verificar QR')
                    ->icon(Heroicon::OutlinedQrCode)
                    ->color('success')
                    ->url(fn (CertificadoEmitido $record): string => url("/verify/{$record->folio_certificado}"), shouldOpenInNewTab: true),
            ])
            ->toolbarActions([]);
    }
}
