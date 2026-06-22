<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class Reserva extends Model
{
    const ACTIVA   = 'activa';
    const VENCIDA  = 'vencida';
    const ASISTIO  = 'asistio';

    /**
     * Minutos de tolerancia antes de liberar la mesa.
     */
    const TOLERANCIA_MINUTOS = 30;

    protected $fillable = [
        'mesa_id',
        'dni_cliente',
        'nombre_cliente',
        'apellido_cliente',
        'fecha',
        'hora_reserva',
        'estado',
        'notas',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
        ];
    }

    // ─── Relaciones ───────────────────────────────────────────────────────────

    public function mesa()
    {
        return $this->belongsTo(Mesa::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeActivas(Builder $query): Builder
    {
        return $query->where('estado', self::ACTIVA);
    }

    public function scopeDeHoy(Builder $query): Builder
    {
        return $query->whereDate('fecha', today());
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    /**
     * Devuelve si la reserva ya superó el tiempo de tolerancia (30 min).
     */
    public function estaVencida(): bool
    {
        if ($this->estado !== self::ACTIVA) {
            return false;
        }

        $horaLimite = Carbon::parse(
            $this->fecha->format('Y-m-d') . ' ' . $this->hora_reserva
        )->addMinutes(self::TOLERANCIA_MINUTOS);

        return now()->greaterThan($horaLimite);
    }

    /**
     * Hora límite de tolerancia formateada.
     */
    public function horaLimite(): string
    {
        return Carbon::parse(
            $this->fecha->format('Y-m-d') . ' ' . $this->hora_reserva
        )->addMinutes(self::TOLERANCIA_MINUTOS)->format('H:i');
    }

    /**
     * Nombre completo del cliente.
     */
    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombre_cliente} {$this->apellido_cliente}";
    }
}
