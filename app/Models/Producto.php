<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Producto extends Model
{
    // NOTA: No importar Controller aquí. Los modelos solo extienden Model.

    protected $fillable = [
        'categoria_id',
        'nombre',
        'descripcion',
        'precio',
        'disponible',
        'imagen',
    ];

    protected function casts(): array
    {
        return [
            'precio'     => 'decimal:2',
            'disponible' => 'boolean',
        ];
    }

    // ─── Relaciones ───────────────────────────────────────────────────────────

    /**
     * Categoría a la que pertenece este producto.
     */
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    /**
     * Detalles de pedido en que aparece este producto.
     */
    public function detallesPedido()
    {
        return $this->hasMany(DetallePedido::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    /**
     * Solo productos disponibles para ordenar.
     */
    public function scopeDisponibles(Builder $query): Builder
    {
        return $query->where('disponible', true);
    }
}