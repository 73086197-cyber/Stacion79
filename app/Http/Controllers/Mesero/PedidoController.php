<?php

namespace App\Http\Controllers\Mesero;

use App\Http\Controllers\Controller;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\DetallePedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    /**
     * Lista los pedidos activos del mesero autenticado.
     */
    public function index()
    {
        $pedidos = Pedido::with(['mesa', 'detalles.producto'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('mesero.pedidos.index', compact('pedidos'));
    }

    /**
     * Formulario para crear un nuevo pedido.
     */
    public function create()
    {
        $mesas     = Mesa::disponibles()->orderBy('numero')->get();
        $productos = Producto::with('categoria')
            ->disponibles()
            ->orderBy('nombre')
            ->get()
            ->groupBy('categoria.nombre');

        return view('mesero.pedidos.create', compact('mesas', 'productos'));
    }

    /**
     * Guarda el nuevo pedido con sus detalles en una transacción.
     */
    public function store(Request $request)
    {
        $request->validate([
            'mesa_id'              => 'required|exists:mesas,id',
            'notas'                => 'nullable|string|max:500',
            'productos'            => 'required|array|min:1',
            'productos.*.id'       => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1|max:50',
        ]);

        DB::beginTransaction();

        try {
            $pedido = Pedido::create([
                'mesa_id' => $request->mesa_id,
                'user_id' => Auth::id(),
                'estado'  => Pedido::PENDIENTE,
                'total'   => 0,
                'notas'   => $request->notas,
            ]);

            $total = 0;

            foreach ($request->productos as $item) {
                $producto = Producto::findOrFail($item['id']);
                $subtotal = $producto->precio * $item['cantidad'];

                DetallePedido::create([
                    'pedido_id'   => $pedido->id,
                    'producto_id' => $producto->id,
                    'cantidad'    => $item['cantidad'],
                    'precio'      => $producto->precio,
                    'subtotal'    => $subtotal,
                ]);

                $total += $subtotal;
            }

            $pedido->update(['total' => $total]);

            // Marcar la mesa como ocupada
            $pedido->mesa->update(['estado' => 'ocupada']);

            DB::commit();

            return redirect()
                ->route('mesero.pedidos.show', $pedido)
                ->with('success', 'Pedido enviado a cocina.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Error al registrar el pedido: ' . $e->getMessage());
        }
    }

    /**
     * Detalle de un pedido específico.
     */
    public function show(Pedido $pedido)
    {
        // Solo puede ver sus propios pedidos
        if ($pedido->user_id !== Auth::id()) {
            abort(403);
        }

        $pedido->load(['mesa', 'detalles.producto', 'pago']);

        return view('mesero.pedidos.show', compact('pedido'));
    }

    /**
     * Cancelar un pedido (solo si está pendiente).
     */
    public function cancelar(Pedido $pedido)
    {
        if ($pedido->user_id !== Auth::id()) {
            abort(403);
        }

        if ($pedido->estado !== Pedido::PENDIENTE) {
            return back()->with('error', 'Solo puedes cancelar pedidos que aún estén pendientes.');
        }

        $pedido->update(['estado' => Pedido::CANCELADO]);
        $pedido->mesa->update(['estado' => 'disponible']);

        return redirect()
            ->route('mesero.pedidos.index')
            ->with('success', 'Pedido cancelado.');
    }
}