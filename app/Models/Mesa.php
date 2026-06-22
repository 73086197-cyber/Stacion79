<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Mesa extends Model
{
    /**
     * Estados posibles de una mesa.
     */
    const DISPONIBLE = 'disponible';
    const OCUPADA    = 'ocupada';
    const RESERVADA  = 'reservada';

    protected $fillable = [
        'numero',
        'estado',
    ];

    // ─── Relaciones ───────────────────────────────────────────────────────────

    /**
     * Pedidos asociados a esta mesa.
     */
    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }

    /**
     * Pedido activo (no finalizado) de esta mesa.
     */
    public function pedidoActivo()
    {
        return $this->hasOne(Pedido::class)
            ->whereNotIn('estado', ['atendido', 'cancelado'])
            ->latest();
    }

    /**
     * Reserva activa asociada a esta mesa (hoy).
     */
    public function reservaActiva()
    {
        return $this->hasOne(Reserva::class)
            ->where('estado', Reserva::ACTIVA)
            ->whereDate('fecha', today())
            ->latest();
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeDisponibles(Builder $query): Builder
    {
        return $query->where('estado', self::DISPONIBLE);
    }

    public function scopeOcupadas(Builder $query): Builder
    {
        return $query->where('estado', self::OCUPADA);
    }

    public function scopeReservadas(Builder $query): Builder
    {
        return $query->where('estado', self::RESERVADA);
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function estaDisponible(): bool
    {
        return $this->estado === self::DISPONIBLE;
    }
}