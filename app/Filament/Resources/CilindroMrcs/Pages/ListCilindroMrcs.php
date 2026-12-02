<?php

namespace App\Filament\Resources\CilindroMrcs\Pages;

use App\Filament\Resources\CilindroMrcs\CilindroMrcResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCilindroMrcs extends ListRecords
{
    protected static string $resource = CilindroMrcResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
