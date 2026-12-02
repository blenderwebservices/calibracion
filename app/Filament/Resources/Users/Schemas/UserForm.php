<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Perfil y Rol RBAC (ISO/IEC 17025)')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')->label('Nombre Completo')->required()->maxLength(150),
                        TextInput::make('email')->label('Correo Electrónico')->email()->required()->unique(ignoreRecord: true),
                        TextInput::make('puesto')->label('Puesto')->required()->default('Técnico en Calibración'),
                        Select::make('rol')
                            ->label('Rol de Acceso')
                            ->options(User::ROLES)
                            ->required()
                            ->default('TECNICO'),
                        TextInput::make('password')
                            ->label('Contraseña')
                            ->password()
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->required(fn (string $operation): bool => $operation === 'create'),
                        Toggle::make('activo')->label('Usuario Activo')->default(true),
                    ]),
            ]);
    }
}
