<?php

namespace App\Filament\Resources\GuiaEquipos\Pages;

use App\Filament\Resources\GuiaEquipos\GuiaEquipoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGuiaEquipo extends EditRecord
{
    protected static string $resource = GuiaEquipoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
