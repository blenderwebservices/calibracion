<?php

namespace App\Filament\Resources\CilindroMrcs\Pages;

use App\Filament\Resources\CilindroMrcs\CilindroMrcResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCilindroMrc extends EditRecord
{
    protected static string $resource = CilindroMrcResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
