<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nombre')->weight('bold')->searchable(),
                TextColumn::make('email')->label('Correo')->searchable(),
                TextColumn::make('puesto')->label('Puesto'),
                TextColumn::make('rol')
                    ->label('Rol')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => User::ROLES[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'ADMIN', 'GERENTE_TECNICO' => 'success',
                        'SUPERVISOR', 'TECNICO' => 'info',
                        default => 'warning',
                    }),
                IconColumn::make('activo')->label('Activo')->boolean(),
            ])
            ->filters([])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([]);
    }
}
