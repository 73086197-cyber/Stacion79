<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $hoy = Carbon::today();
        $inicioSemana = Carbon::now()->startOfWeek();
        $inicioMes = Carbon::now()->startOfMonth();

        $stats = [
            'mesas_disponibles' => Mesa::disponibles()->count(),
            'mesas_ocupadas' => Mesa::ocupadas()->count(),
            'pedidos_activos' => Pedido::activos()->count(),

            // ─── CLAVE CORREGIDA AQUÍ: Se añade directamente al arreglo $stats ───
            'pedidos_hoy' => Pedido::whereDate('created_at', $hoy)->count(),

            // Ingresos
            'ingresos_hoy' => Pedido::whereDate('created_at', $hoy)->where('estado', 'atendido')->sum('total'),
            'ingresos_semana' => Pedido::where('created_at', '>=', $inicioSemana)->where('estado', 'atendido')->sum('total'),
            'ingresos_mes' => Pedido::where('created_at', '>=', $inicioMes)->where('estado', 'atendido')->sum('total'),

            'total_productos' => Producto::count(),
            'total_usuarios' => User::count(),
        ];

        // Platos más vendidos (Join con detalles)
        $topProductos = DB::table('detalle_pedidos')
            ->join('productos', 'detalle_pedidos.producto_id', '=', 'productos.id')
            ->join('pedidos', 'detalle_pedidos.pedido_id', '=', 'pedidos.id')
            ->where('pedidos.estado', 'atendido')
            ->select('productos.nombre', DB::raw('SUM(detalle_pedidos.cantidad) as total_vendido'), DB::raw('SUM(detalle_pedidos.subtotal) as total_ingreso'))
            ->groupBy('productos.id', 'productos.nombre')
            ->orderByDesc('total_vendido')
            ->limit(5)
            ->get();

        // Platos menos vendidos
        $peoresProductos = DB::table('productos')
            ->leftJoin('detalle_pedidos', 'productos.id', '=', 'detalle_pedidos.producto_id')
            ->leftJoin('pedidos', function ($join) {
                $join->on('detalle_pedidos.pedido_id', '=', 'pedidos.id')
                    ->where('pedidos.estado', '=', 'atendido');
            })
            ->select('productos.nombre', DB::raw('COALESCE(SUM(detalle_pedidos.cantidad), 0) as total_vendido'))
            ->groupBy('productos.id', 'productos.nombre')
            ->orderBy('total_vendido')
            ->limit(5)
            ->get();

        $pedidos_recientes = Pedido::with(['mesa', 'mesero'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'topProductos', 'peoresProductos', 'pedidos_recientes'));
    }
}
