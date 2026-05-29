<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Categoria extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    // ─── Relaciones ───────────────────────────────────────────────────────────

    /**
     * Productos pertenecientes a esta categoría.
     */
    public function productos()
    {
        return $this->hasMany(Producto::class);
    }

    /**
     * Solo productos disponibles de esta categoría.
     */
    public function productosDisponibles()
    {
        return $this->hasMany(Producto::class)->where('disponible', true);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    /**
     * Solo categorías activas (visibles en el menú).
     */
    public function scopeActivas(Builder $query): Builder
    {
        return $query->where('activo', true);
    }
}