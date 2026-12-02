<?php

namespace App\Filament\Resources\CertificadoEmitidos;

use App\Filament\Resources\CertificadoEmitidos\Pages\ListCertificadoEmitidos;
use App\Filament\Resources\CertificadoEmitidos\Tables\CertificadoEmitidosTable;
use App\Models\CertificadoEmitido;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CertificadoEmitidoResource extends Resource
{
    protected static ?string $model = CertificadoEmitido::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCheckBadge;

    protected static string|UnitEnum|null $navigationGroup = 'Operación LIMS';

    protected static ?string $navigationLabel = 'Certificados (FM78.1)';

    protected static ?string $modelLabel = 'Certificado Emitido';

    protected static ?string $pluralModelLabel = 'Certificados Emitidos';

    protected static ?int $navigationSort = 3;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return CertificadoEmitidosTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCertificadoEmitidos::route('/'),
        ];
    }
}
