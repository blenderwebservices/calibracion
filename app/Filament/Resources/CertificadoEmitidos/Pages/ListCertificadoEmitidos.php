<?php

namespace App\Filament\Resources\CertificadoEmitidos\Pages;

use App\Filament\Resources\CertificadoEmitidos\CertificadoEmitidoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCertificadoEmitidos extends ListRecords
{
    protected static string $resource = CertificadoEmitidoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
