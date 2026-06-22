<?php

namespace App\Http\Controllers\Mesero;

use App\Http\Controllers\Controller;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Reserva;
use Illuminate\Support\Facades\Auth;

class PollingController extends Controller
{
    /**
     * Devuelve el estado actual de las mesas y los pedidos del mesero
     * para actualizar el Dashboard sin recargar la página.
     */
    public function getEstadosDash()
    {
        // Liberar mesas cuya reserva activa ha vencido (como en DashboardController)
        $this->liberarReservasVencidas();

        $mesas = Mesa::with(['pedidoActivo', 'reservaActiva'])->orderBy('numero')->get()
            ->map(function ($mesa) {
                return [
                    'id' => $mesa->id,
                    'numero' => $mesa->numero,
                    'estado' => $mesa->estado,
                    'tiene_reserva' => $mesa->reservaActiva ? true : false,
                    'reserva_hora' => $mesa->reservaActiva ? $mesa->reservaActiva->hora_reserva : null,
                    'pedido_total' => $mesa->pedidoActivo ? number_format($mesa->pedidoActivo->total, 2) : null,
                ];
            });

        $mis_pedidos = Pedido::with('detalles')
            ->where('user_id', Auth::id())
            ->activos()
            ->latest()
            ->get()
            ->map(function ($pedido) {
                return [
                    'id' => $pedido->id,
                    'mesa_numero' => $pedido->mesa->numero,
                    'estado' => $pedido->estado,
                    'estado_badge' => $this->getBadgeClass($pedido->estado),
                    'estado_texto' => str_replace('_', ' ', $pedido->estado),
                    'items_count' => $pedido->detalles->count(),
                    'hora' => $pedido->created_at->format('H:i'),
                    'total' => number_format($pedido->total, 2),
                ];
            });

        return response()->json([
            'mesas' => $mesas,
            'mis_pedidos' => $mis_pedidos,
        ]);
    }

    /**
     * Devuelve el estado actual de un pedido específico.
     */
    public function getEstadoPedido(Pedido $pedido)
    {
        if ($pedido->user_id !== Auth::id()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        return response()->json([
            'id' => $pedido->id,
            'estado' => $pedido->estado,
            'estado_badge' => $this->getBadgeClass($pedido->estado),
            'estado_texto' => str_replace('_', ' ', $pedido->estado),
            'esta_listo' => $pedido->estado === 'listo',
            'esta_atendido' => $pedido->estado === 'atendido',
        ]);
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    private function getBadgeClass($estado)
    {
        return match ($estado) {
            'listo', 'atendido' => 'badge-success',
            'en_preparacion' => 'badge-warning',
            'cancelado' => 'badge-danger',
            default => 'badge-muted',
        };
    }

    private function liberarReservasVencidas(): void
    {
        $reservasActivas = Reserva::activas()->deHoy()->with('mesa')->get();

        foreach ($reservasActivas as $reserva) {
            if ($reserva->estaVencida()) {
                $reserva->update(['estado' => Reserva::VENCIDA]);

                if ($reserva->mesa->estado === Mesa::RESERVADA) {
                    $reserva->mesa->update(['estado' => Mesa::DISPONIBLE]);
                }
            }
        }
    }
}
