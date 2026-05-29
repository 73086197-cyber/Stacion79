<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;

class PedidoController extends Controller
{
    /**
     * Supervisión de todos los pedidos (admin).
     */
    public function index()
    {
        $pedidos = Pedido::with(['mesa', 'mesero', 'pago'])
            ->latest()
            ->paginate(20);

        return view('admin.pedidos.index', compact('pedidos'));
    }

    /**
     * Cancelar un pedido desde el panel admin.
     */
    public function cancelar(Pedido $pedido)
    {
        if ($pedido->estaFinalizado()) {
            return back()->with('error', 'Este pedido ya está finalizado y no puede modificarse.');
        }

        $pedido->update(['estado' => Pedido::CANCELADO]);

        // Liberar la mesa
        $pedido->mesa->update(['estado' => 'disponible']);

        return back()->with('success', 'Pedido cancelado.');
    }
}
