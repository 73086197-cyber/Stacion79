<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Pedido extends Model
{
    /**
     * Estados posibles del pedido.
     */
    const PENDIENTE       = 'pendiente';
    const EN_PREPARACION  = 'en_preparacion';
    const LISTO           = 'listo';
    const ATENDIDO        = 'atendido';
    const CANCELADO       = 'cancelado';

    protected $fillable = [
        'mesa_id',
        'user_id',
        'total',
        'estado',
        'notas',
        'cliente_nombre',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
        ];
    }

    // ─── Relaciones ───────────────────────────────────────────────────────────

    /**
     * Mesa a la que pertenece este pedido.
     */
    public function mesa()
    {
        return $this->belongsTo(Mesa::class);
    }

    /**
     * Mesero que registró el pedido.
     */
    public function mesero()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Alias semántico de mesero() para compatibilidad.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Líneas de detalle (productos) del pedido.
     */
    public function detalles()
    {
        return $this->hasMany(DetallePedido::class);
    }

    /**
     * Pago registrado para este pedido.
     */
    public function pago()
    {
        return $this->hasOne(Pago::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopePendientes(Builder $query): Builder
    {
        return $query->where('estado', self::PENDIENTE);
    }

    public function scopeEnCocina(Builder $query): Builder
    {
        // Incluye 'listo' para que la comanda permanezca visible hasta que el mesero retire el plato
        return $query->whereIn('estado', [self::PENDIENTE, self::EN_PREPARACION, self::LISTO]);
    }

    public function scopeActivos(Builder $query): Builder
    {
        return $query->whereNotIn('estado', [self::ATENDIDO, self::CANCELADO]);
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function estaCancelado(): bool
    {
        return $this->estado === self::CANCELADO;
    }

    public function estaAtendido(): bool
    {
        return $this->estado === self::ATENDIDO;
    }

    public function estaFinalizado(): bool
    {
        return in_array($this->estado, [self::ATENDIDO, self::CANCELADO]);
    }
}