<?php

namespace App\Filament\Resources\OrdenServicios\Pages;

use App\Filament\Resources\OrdenServicios\OrdenServicioResource;
use App\Services\ExcelLimsImporterService;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;

class ListOrdenServicios extends ListRecords
{
    protected static string $resource = OrdenServicioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('import_excel')
                ->label('Importar Libro Excel (.xlsx)')
                ->icon(Heroicon::OutlinedArrowUpTray)
                ->color('info')
                ->schema([
                    FileUpload::make('excel_file')
                        ->label('Archivo Excel Enjoy Safety (1_App .. 6_Cert)')
                        ->disk('local')
                        ->directory('excel-imports')
                        ->acceptedFileTypes([
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/octet-stream',
                        ])
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $fullPath = Storage::disk('local')->path($data['excel_file']);
                    $orden = app(ExcelLimsImporterService::class)->importCalibrationWorkbook($fullPath);
                    Notification::make()
                        ->title("Libro importado: Folio {$orden->folio_certificado}")
                        ->body("Cliente: {$orden->cliente->razon_social} • Canales calculados con GUM (k=2).")
                        ->success()
                        ->send();
                }),
            CreateAction::make(),
        ];
    }
}
