<?php

namespace App\Http\Controllers\Mesero;

use App\Http\Controllers\Controller;
use App\Models\Mesa;
use App\Models\Pedido;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $mesas = Mesa::with('pedidoActivo')->orderBy('numero')->get();

        $mis_pedidos = Pedido::with(['mesa', 'detalles.producto'])
            ->where('user_id', Auth::id())
            ->activos()
            ->latest()
            ->get();

        return view('mesero.dashboard', compact('mesas', 'mis_pedidos'));
    }
}
