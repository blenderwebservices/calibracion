<?php

namespace App\Filament\Resources\OrdenServicios;

use App\Filament\Resources\OrdenServicios\Pages\CreateOrdenServicio;
use App\Filament\Resources\OrdenServicios\Pages\EditOrdenServicio;
use App\Filament\Resources\OrdenServicios\Pages\ListOrdenServicios;
use App\Filament\Resources\OrdenServicios\Schemas\OrdenServicioForm;
use App\Filament\Resources\OrdenServicios\Tables\OrdenServiciosTable;
use App\Models\OrdenServicio;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class OrdenServicioResource extends Resource
{
    protected static ?string $model = OrdenServicio::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'Operación LIMS';

    protected static ?string $navigationLabel = 'Órdenes de Servicio (FA71.1)';

    protected static ?string $modelLabel = 'Orden de Servicio';

    protected static ?string $pluralModelLabel = 'Órdenes de Servicio';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return OrdenServicioForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OrdenServiciosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrdenServicios::route('/'),
            'create' => CreateOrdenServicio::route('/create'),
            'edit' => EditOrdenServicio::route('/{record}/edit'),
        ];
    }
}
