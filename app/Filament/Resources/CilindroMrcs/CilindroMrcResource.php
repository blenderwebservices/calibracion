<?php

namespace App\Filament\Resources\CilindroMrcs;

use App\Filament\Resources\CilindroMrcs\Pages\CreateCilindroMrc;
use App\Filament\Resources\CilindroMrcs\Pages\EditCilindroMrc;
use App\Filament\Resources\CilindroMrcs\Pages\ListCilindroMrcs;
use App\Filament\Resources\CilindroMrcs\RelationManagers\ComponentesRelationManager;
use App\Filament\Resources\CilindroMrcs\Schemas\CilindroMrcForm;
use App\Filament\Resources\CilindroMrcs\Tables\CilindroMrcsTable;
use App\Models\CilindroMrc;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CilindroMrcResource extends Resource
{
    protected static ?string $model = CilindroMrc::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBeaker;

    protected static string|UnitEnum|null $navigationGroup = 'Catálogos Maestros';

    protected static ?string $navigationLabel = 'Cilindros Patrón (MRC)';

    protected static ?string $modelLabel = 'Cilindro MRC';

    protected static ?string $pluralModelLabel = 'Cilindros MRC';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return CilindroMrcForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CilindroMrcsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            ComponentesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCilindroMrcs::route('/'),
            'create' => CreateCilindroMrc::route('/create'),
            'edit' => EditCilindroMrc::route('/{record}/edit'),
        ];
    }
}
