<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallePedido extends Model
{
    protected $fillable = [
        'pedido_id',
        'producto_id',
        'cantidad',
        'precio',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'precio'   => 'decimal:2',
            'subtotal' => 'decimal:2',
            'cantidad' => 'integer',
        ];
    }

    // ─── Relaciones ───────────────────────────────────────────────────────────

    /**
     * Pedido al que pertenece este detalle.
     */
    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }

    /**
     * Producto de esta línea de detalle.
     */
    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}