<?php

namespace App\Filament\Resources\GuiaEquipos\Pages;

use App\Filament\Resources\GuiaEquipos\GuiaEquipoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGuiaEquipos extends ListRecords
{
    protected static string $resource = GuiaEquipoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
