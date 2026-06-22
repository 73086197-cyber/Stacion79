<?php

namespace App\Http\Controllers\Mesero;

use App\Http\Controllers\Controller;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\DetallePedido;
use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    /**
     * Lista los pedidos del mesero autenticado.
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
     * Formulario para crear un nuevo pedido (puede venir con mesa_id pre-seleccionada).
     */
    public function create(Request $request)
    {
        $mesas = Mesa::whereIn('estado', ['disponible', 'reservada'])
            ->orderBy('numero')
            ->get();

        $productos = Producto::with('categoria')
            ->disponibles()
            ->orderBy('nombre')
            ->get()
            ->groupBy('categoria.nombre');

        $mesa_preseleccionada = $request->has('mesa_id')
            ? Mesa::with('reservaActiva')->find($request->mesa_id)
            : null;

        return view('mesero.pedidos.create', compact('mesas', 'productos', 'mesa_preseleccionada'));
    }

    /**
     * Guarda el nuevo pedido con sus detalles en una transacción.
     * Si la mesa está reservada, valida el DNI del cliente.
     */
    public function store(Request $request)
    {
        $request->validate([
            'mesa_id'              => 'required|exists:mesas,id',
            'notas'                => 'nullable|string|max:500',
            'productos'            => 'required|array|min:1',
            'productos.*.id'       => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1|max:50',
            'dni_verificado'       => 'nullable|string',
        ]);

        $mesa = Mesa::with('reservaActiva')->findOrFail($request->mesa_id);

        // Validación especial para mesas reservadas
        if ($mesa->estado === Mesa::RESERVADA) {
            if (empty($request->dni_verificado)) {
                return back()->withInput()
                    ->with('error', 'Esta mesa tiene una reserva activa. Debe verificar el DNI del cliente antes de registrar el pedido.');
            }

            $reserva = $mesa->reservaActiva;

            if (! $reserva || $reserva->dni_cliente !== trim($request->dni_verificado)) {
                return back()->withInput()
                    ->with('error', 'El DNI ingresado no coincide con el cliente de la reserva.');
            }
        }

        DB::beginTransaction();

        try {
            $pedido = Pedido::create([
                'mesa_id' => $mesa->id,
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
            $mesa->update(['estado' => Mesa::OCUPADA]);

            // Si había reserva activa, marcarla como que asistió
            if ($mesa->reservaActiva) {
                $mesa->reservaActiva->update(['estado' => Reserva::ASISTIO]);
            }

            DB::commit();

            return redirect()
                ->route('mesero.pedidos.show', $pedido)
                ->with('success', 'Pedido enviado a cocina correctamente.');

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
        if ($pedido->user_id !== Auth::id()) {
            abort(403);
        }

        $pedido->load(['mesa', 'detalles.producto', 'pago']);

        return view('mesero.pedidos.show', compact('pedido'));
    }

    /**
     * Formulario de edición de un pedido (solo pendiente o en_preparacion).
     */
    public function edit(Pedido $pedido)
    {
        if ($pedido->user_id !== Auth::id()) {
            abort(403);
        }

        if ($pedido->estaFinalizado()) {
            return back()->with('error', 'No se puede editar un pedido que ya está finalizado.');
        }

        $pedido->load(['detalles.producto', 'mesa']);

        $productos = Producto::with('categoria')
            ->disponibles()
            ->orderBy('nombre')
            ->get()
            ->groupBy('categoria.nombre');

        return view('mesero.pedidos.edit', compact('pedido', 'productos'));
    }

    /**
     * Actualiza los ítems de un pedido existente (reemplaza detalles + recalcula total).
     */
    public function update(Request $request, Pedido $pedido)
    {
        if ($pedido->user_id !== Auth::id()) {
            abort(403);
        }

        if ($pedido->estaFinalizado()) {
            return back()->with('error', 'No se puede modificar un pedido finalizado.');
        }

        $request->validate([
            'notas'                => 'nullable|string|max:500',
            'productos'            => 'required|array|min:1',
            'productos.*.id'       => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1|max:50',
        ]);

        DB::beginTransaction();

        try {
            // Eliminar detalles anteriores y recriar
            $pedido->detalles()->delete();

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

            $pedido->update([
                'total'  => $total,
                'notas'  => $request->notas,
                'estado' => Pedido::PENDIENTE, // Regresar a pendiente para que cocina lo vea de nuevo
            ]);

            DB::commit();

            return redirect()
                ->route('mesero.pedidos.show', $pedido)
                ->with('success', 'Pedido modificado y reenviado a cocina.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Error al modificar el pedido: ' . $e->getMessage());
        }
    }

    /**
     * Cancela un pedido y libera la mesa.
     */
    public function cancelar(Pedido $pedido)
    {
        if ($pedido->user_id !== Auth::id()) {
            abort(403);
        }

        if ($pedido->estaFinalizado()) {
            return back()->with('error', 'Este pedido ya fue finalizado y no puede cancelarse.');
        }

        $pedido->update(['estado' => Pedido::CANCELADO]);
        $pedido->mesa->update(['estado' => Mesa::DISPONIBLE]);

        return redirect()
            ->route('mesero.dashboard')
            ->with('success', 'Pedido cancelado. La mesa quedó disponible.');
    }

    /**
     * Asigna un nombre de cliente o sub-mesa al pedido.
     */
    public function asignar(Request $request, Pedido $pedido)
    {
        if ($pedido->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'cliente_nombre' => 'required|string|max:100',
        ]);

        $pedido->update(['cliente_nombre' => $request->cliente_nombre]);

        return back()->with('success', 'Pedido asignado a: ' . $request->cliente_nombre);
    }
}