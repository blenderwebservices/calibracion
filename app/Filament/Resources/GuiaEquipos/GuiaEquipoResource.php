<?php

namespace App\Filament\Resources\GuiaEquipos;

use App\Filament\Resources\GuiaEquipos\Pages\CreateGuiaEquipo;
use App\Filament\Resources\GuiaEquipos\Pages\EditGuiaEquipo;
use App\Filament\Resources\GuiaEquipos\Pages\ListGuiaEquipos;
use App\Filament\Resources\GuiaEquipos\Schemas\GuiaEquipoForm;
use App\Filament\Resources\GuiaEquipos\Tables\GuiaEquiposTable;
use App\Models\GuiaEquipo;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class GuiaEquipoResource extends Resource
{
    protected static ?string $model = GuiaEquipo::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static string|UnitEnum|null $navigationGroup = 'Catálogos Maestros';

    protected static ?string $navigationLabel = 'Guías de Mantenimiento';

    protected static ?string $modelLabel = 'Guía de Equipo';

    protected static ?string $pluralModelLabel = 'Guías de Mantenimiento y Calibración';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return GuiaEquipoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GuiaEquiposTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGuiaEquipos::route('/'),
            'create' => CreateGuiaEquipo::route('/create'),
            'edit' => EditGuiaEquipo::route('/{record}/edit'),
        ];
    }
}
