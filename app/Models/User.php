<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLES = [
        'RECEPCION' => 'Recepción / Atención a Clientes',
        'VENTAS' => 'Ejecutivo Comercial / Ventas',
        'TECNICO' => 'Técnico en Calibración',
        'SUPERVISOR' => 'Supervisor de Laboratorio',
        'GERENTE_TECNICO' => 'Gerente Técnico',
        'ADMIN' => 'Administrador del Sistema',
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'puesto',
        'rol',
        'firma_digital_url',
        'activo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return (bool) $this->activo;
    }

    public function isGerenteTecnico(): bool
    {
        return in_array($this->rol, ['GERENTE_TECNICO', 'ADMIN'], true);
    }
}
