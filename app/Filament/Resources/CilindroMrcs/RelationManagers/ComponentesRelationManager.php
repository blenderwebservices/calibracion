<?php

namespace App\Filament\Resources\CilindroMrcs\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ComponentesRelationManager extends RelationManager
{
    protected static string $relationship = 'componentes';

    protected static ?string $title = 'Gases / Analitos Certificados del Cilindro';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('gas_analito')->label('Gas / Analito')->required()->placeholder('CH4 (Metano)'),
                TextInput::make('analito_key')->label('Clave Analito')->placeholder('EX_VOL, O2, H2S, CO'),
                TextInput::make('unidad_si')->label('Unidad SI')->required()->placeholder('cmol·mol⁻¹, µmol·mol⁻¹'),
                TextInput::make('valor_certificado')->label('Valor Certificado')->numeric()->step('0.0001')->required(),
                TextInput::make('incertidumbre_expandida')->label('Incertidumbre ±U')->numeric()->step('0.0001')->required(),
                TextInput::make('factor_k')->label('Factor k')->numeric()->step('0.01')->default(2.0)->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('gas_analito')
            ->columns([
                TextColumn::make('gas_analito')->label('Gas / Analito')->weight('bold'),
                TextColumn::make('valor_certificado')->label('Valor Cert.')->fontFamily('mono'),
                TextColumn::make('incertidumbre_expandida')->label('±U')->fontFamily('mono'),
                TextColumn::make('factor_k')->label('k')->fontFamily('mono'),
                TextColumn::make('unidad_si')->label('Unidad SI'),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
