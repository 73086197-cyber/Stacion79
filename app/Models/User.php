<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Roles disponibles en el sistema.
     */
    const ROLE_ADMIN  = 'admin';
    const ROLE_MESERO = 'mesero';
    const ROLE_COCINA = 'cocina';

    /**
     * Atributos asignables masivamente.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'activo',
    ];

    /**
     * Atributos ocultos en serialización.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts de atributos.
     * 'hashed' cifra la contraseña automáticamente al asignarla.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'activo'            => 'boolean',
        ];
    }

    // ─── Relaciones ───────────────────────────────────────────────────────────

    /**
     * Pedidos tomados por este usuario (mesero).
     */
    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }

    /**
     * Pagos confirmados por este usuario (mesero).
     */
    public function pagosConfirmados()
    {
        return $this->hasMany(Pago::class, 'confirmado_por');
    }

    // ─── Helpers de rol ───────────────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isMesero(): bool
    {
        return $this->role === self::ROLE_MESERO;
    }

    public function isCocina(): bool
    {
        return $this->role === self::ROLE_COCINA;
    }

    // ─── Utilidades ───────────────────────────────────────────────────────────

    /**
     * Iniciales del nombre para mostrar en avatares.
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->map(fn(string $name) => Str::of($name)->substr(0, 1))
            ->implode('');
    }
}
