<?php

namespace App\Http\Controllers\Cocina;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Http\Request;

class CocinaController extends Controller
{
    /**
     * Panel de cocina: muestra todas las comandas activas ordenadas por hora de llegada.
     */
    public function index()
    {
        return view('cocina.index');
    }

    /**
     * Endpoint para polling JSON de comandas activas.
     */
    public function getPedidos()
    {
        $pedidos = Pedido::with(['mesa', 'detalles.producto', 'mesero'])
            ->enCocina()
            ->orderBy('created_at')
            ->get()
            ->map(function ($pedido) {
                return [
                    'id' => $pedido->id,
                    'mesa_numero' => $pedido->mesa->numero,
                    'estado' => $pedido->estado,
                    'mesero_nombre' => $pedido->mesero->name,
                    'created_at' => $pedido->created_at->toIso8601String(),
                    'created_at_human' => $pedido->created_at->format('H:i'),
                    'notas' => $pedido->notas,
                    'minutos_transcurridos' => $pedido->created_at->diffInMinutes(now()),
                    'detalles' => $pedido->detalles->map(function ($detalle) {
                        return [
                            'cantidad' => $detalle->cantidad,
                            'producto_nombre' => $detalle->producto->nombre,
                        ];
                    })
                ];
            });

        return response()->json($pedidos);
    }

    /**
     * Cambia el estado de un pedido desde cocina.
     * Solo permite: pendiente → en_preparacion → listo
     */
    public function cambiarEstado(Request $request, Pedido $pedido)
    {
        $request->validate([
            'estado' => 'required|in:en_preparacion,listo',
        ]);

        $transicionesPermitidas = [
            Pedido::PENDIENTE      => [Pedido::EN_PREPARACION],
            Pedido::EN_PREPARACION => [Pedido::LISTO],
        ];

        $estadosPermitidos = $transicionesPermitidas[$pedido->estado] ?? [];

        if (! in_array($request->estado, $estadosPermitidos)) {
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Transición no permitida'], 422);
            }
            return back()->with('error', "No se puede cambiar de '{$pedido->estado}' a '{$request->estado}'.");
        }

        $pedido->update(['estado' => $request->estado]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', "Pedido #{$pedido->id} actualizado a: {$request->estado}.");
    }
}