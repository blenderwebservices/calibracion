<?php

namespace App\Filament\Resources\Clientes\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ContactosRelationManager extends RelationManager
{
    protected static string $relationship = 'contactos';

    protected static ?string $title = 'Agenda de Contactos (BD2)';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')->label('Nombre Completo')->required()->maxLength(150),
                TextInput::make('email')->label('Correo Electrónico')->email()->maxLength(150),
                TextInput::make('telefono')->label('Teléfono')->maxLength(60),
                TextInput::make('celular')->label('Celular')->maxLength(60),
                Toggle::make('es_principal')->label('Contacto Principal')->default(false),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nombre')
            ->columns([
                TextColumn::make('nombre')->label('Nombre')->searchable()->weight('bold'),
                TextColumn::make('email')->label('Correo')->searchable(),
                TextColumn::make('telefono')->label('Teléfono'),
                TextColumn::make('celular')->label('Celular'),
                IconColumn::make('es_principal')->label('Principal')->boolean(),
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
