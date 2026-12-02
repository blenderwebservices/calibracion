<?php

namespace App\Filament\Resources\CertificadoEmitidos\Pages;

use App\Filament\Resources\CertificadoEmitidos\CertificadoEmitidoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCertificadoEmitido extends EditRecord
{
    protected static string $resource = CertificadoEmitidoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
