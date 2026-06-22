<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    /**
     * Métodos de pago disponibles.
     */
    const METODO_QR            = 'qr';
    const METODO_TRANSFERENCIA = 'transferencia';
    const METODO_EFECTIVO      = 'efectivo';

    protected $fillable = [
        'pedido_id',
        'metodo_pago',
        'monto',
        'monto_recibido',
        'confirmado',
        'confirmado_por',  // FK al User (mesero) que confirmó
        'fecha_pago',
    ];

    protected function casts(): array
    {
        return [
            'monto'      => 'decimal:2',
            'confirmado' => 'boolean',
            'fecha_pago' => 'datetime',
        ];
    }

    // ─── Relaciones ───────────────────────────────────────────────────────────

    /**
     * Pedido al que pertenece este pago.
     */
    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }

    /**
     * Usuario (mesero) que confirmó el pago manualmente.
     */
    public function confirmador()
    {
        return $this->belongsTo(User::class, 'confirmado_por');
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function estaConfirmado(): bool
    {
        return $this->confirmado === true;
    }

    /**
     * Etiqueta legible del método de pago.
     */
    public function metodoPagoLabel(): string
    {
        return match ($this->metodo_pago) {
            self::METODO_QR            => 'QR / Yape',
            self::METODO_TRANSFERENCIA => 'Transferencia Bancaria',
            self::METODO_EFECTIVO      => 'Efectivo',
            default                    => ucfirst($this->metodo_pago),
        };
    }
}
