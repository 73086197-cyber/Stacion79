<?php

namespace App\Http\Controllers\Mesero;

use App\Http\Controllers\Controller;
use App\Models\Pago;
use App\Models\Pedido;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PagoController extends Controller
{
    /**
     * Formulario para registrar el pago de un pedido.
     */
    public function create(Pedido $pedido)
    {
        // Verificar que el pedido esté listo o pendiente (no cancelado ni ya atendido)
        if ($pedido->estaFinalizado()) {
            return redirect()
                ->route('mesero.pedidos.show', $pedido)
                ->with('error', 'Este pedido ya está finalizado.');
        }

        // Verificar que no tenga pago registrado
        if ($pedido->pago) {
            return redirect()
                ->route('mesero.pedidos.show', $pedido)
                ->with('error', 'Este pedido ya tiene un pago registrado.');
        }

        $pedido->load(['detalles.producto', 'mesa']);

        return view('mesero.pagos.create', compact('pedido'));
    }

    /**
     * Registra el pago y marca el pedido como atendido.
     */
    public function store(Request $request, Pedido $pedido)
    {
        $request->validate([
            'metodo_pago'    => 'required|in:qr,transferencia,efectivo',
            'monto_recibido' => 'nullable|numeric|min:' . $pedido->total,
        ]);

        if ($pedido->estaFinalizado()) {
            return back()->with('error', 'Este pedido ya está finalizado.');
        }

        Pago::create([
            'pedido_id'      => $pedido->id,
            'metodo_pago'    => $request->metodo_pago,
            'monto'          => $pedido->total,
            'monto_recibido' => $request->metodo_pago === 'efectivo' ? $request->monto_recibido : null,
            'confirmado'     => true,
            'confirmado_por' => Auth::id(),
            'fecha_pago'     => Carbon::now(),
        ]);

        $pedido->update(['estado' => Pedido::ATENDIDO]);
        $pedido->mesa->update(['estado' => 'disponible']);

        return redirect()
            ->route('mesero.pedidos.show', $pedido)
            ->with('success', 'Pago registrado. Mesa liberada.');
    }
}