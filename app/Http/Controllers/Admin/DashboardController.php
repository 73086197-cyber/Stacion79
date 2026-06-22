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

        // 1. Ventas por día (Últimos 7 días)
        $ultimos7Dias = Carbon::today()->subDays(6);
        $ventasDB = DB::table('pedidos')
            ->where('estado', 'atendido')
            ->where('created_at', '>=', $ultimos7Dias)
            ->select(DB::raw('DATE(created_at) as fecha'), DB::raw('SUM(total) as total'))
            ->groupBy('fecha')
            ->get()
            ->keyBy('fecha');
            
        $chartVentasDia = [];
        for ($i = 6; $i >= 0; $i--) {
            $fecha = Carbon::today()->subDays($i)->format('Y-m-d');
            $diaNombre = ucfirst(Carbon::today()->subDays($i)->isoFormat('dddd'));
            $chartVentasDia[$diaNombre] = isset($ventasDB[$fecha]) ? (float)$ventasDB[$fecha]->total : 0;
        }

        // 2. Platos más vendidos (Top 10)
        $topProductos = DB::table('detalle_pedidos')
            ->join('productos', 'detalle_pedidos.producto_id', '=', 'productos.id')
            ->join('pedidos', 'detalle_pedidos.pedido_id', '=', 'pedidos.id')
            ->where('pedidos.estado', 'atendido')
            ->select('productos.nombre', DB::raw('SUM(detalle_pedidos.cantidad) as total_vendido'), DB::raw('SUM(detalle_pedidos.subtotal) as total_ingreso'))
            ->groupBy('productos.id', 'productos.nombre')
            ->orderByDesc('total_vendido')
            ->limit(10)
            ->get();

        // 3. Ventas por categoría
        $ventasCategoria = DB::table('detalle_pedidos')
            ->join('productos', 'detalle_pedidos.producto_id', '=', 'productos.id')
            ->join('categorias', 'productos.categoria_id', '=', 'categorias.id')
            ->join('pedidos', 'detalle_pedidos.pedido_id', '=', 'pedidos.id')
            ->where('pedidos.estado', 'atendido')
            ->select('categorias.nombre', DB::raw('SUM(detalle_pedidos.subtotal) as total'))
            ->groupBy('categorias.id', 'categorias.nombre')
            ->get();

        // 4. Métodos de pago
        $metodosPago = DB::table('pagos')
            ->select('metodo_pago', DB::raw('COUNT(*) as cantidad'))
            ->groupBy('metodo_pago')
            ->get();

        // 5. Pedidos por hora (Hoy)
        $pedidosPorHoraDB = DB::table('pedidos')
            ->whereDate('created_at', $hoy)
            ->select(DB::raw('HOUR(created_at) as hora'), DB::raw('COUNT(*) as cantidad'))
            ->groupBy('hora')
            ->get()
            ->keyBy('hora');
            
        $chartPedidosHora = [];
        for ($h = 12; $h <= 23; $h++) {
            $chartPedidosHora[str_pad($h, 2, '0', STR_PAD_LEFT) . ':00'] = isset($pedidosPorHoraDB[$h]) ? $pedidosPorHoraDB[$h]->cantidad : 0;
        }

        // 6. Rendimiento de los meseros (Mes actual)
        $rendimientoMeseros = DB::table('pedidos')
            ->join('users', 'pedidos.user_id', '=', 'users.id')
            ->where('pedidos.estado', 'atendido')
            ->where('pedidos.created_at', '>=', $inicioMes)
            ->select('users.name as mesero', DB::raw('COUNT(*) as cantidad_pedidos'), DB::raw('SUM(total) as total_vendido'))
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total_vendido')
            ->get();

        // 7. Estado actual de los pedidos (Hoy)
        $estadoPedidos = DB::table('pedidos')
            ->whereDate('created_at', $hoy)
            ->select('estado', DB::raw('COUNT(*) as cantidad'))
            ->groupBy('estado')
            ->get();

        $pedidos_recientes = Pedido::with(['mesa', 'mesero'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'stats', 'topProductos', 'chartVentasDia', 'ventasCategoria',
            'metodosPago', 'chartPedidosHora', 'rendimientoMeseros', 
            'estadoPedidos', 'pedidos_recientes'
        ));
    }
}
