@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-black">Dashboard & Reportes</h1>
    <div class="text-sm text-text-muted">Actualizado: {{ now()->format('d/m/Y H:i') }}</div>
</div>

<!-- KPI Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="card p-5 border-l-4 border-l-brand">
        <div class="text-text-muted text-xs font-bold uppercase tracking-wider mb-1">Ingresos Hoy</div>
        <div class="text-3xl font-black text-brand">S/ {{ number_format($stats['ingresos_hoy'], 2) }}</div>
        <div class="text-sm text-text-muted mt-2">{{ $stats['pedidos_hoy'] }} pedidos completados</div>
    </div>
    <div class="card p-5 border-l-4 border-l-success">
        <div class="text-text-muted text-xs font-bold uppercase tracking-wider mb-1">Ingresos de la Semana</div>
        <div class="text-3xl font-black text-success">S/ {{ number_format($stats['ingresos_semana'], 2) }}</div>
    </div>
    <div class="card p-5 border-l-4 border-l-info">
        <div class="text-text-muted text-xs font-bold uppercase tracking-wider mb-1">Ingresos del Mes</div>
        <div class="text-3xl font-black text-info">S/ {{ number_format($stats['ingresos_mes'], 2) }}</div>
    </div>
    <div class="card p-5 border-l-4 border-l-warning">
        <div class="text-text-muted text-xs font-bold uppercase tracking-wider mb-1">Mesas / Pedidos Activos</div>
        <div class="text-3xl font-black text-warning">{{ $stats['mesas_ocupadas'] }} / {{ $stats['pedidos_activos'] }}</div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Gráficos -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- 1. Ventas por día (Líneas) -->
    <div class="card p-4">
        <h2 class="card-title mb-4">📈 Ventas últimos 7 días</h2>
        <canvas id="ventasDiaChart"></canvas>
    </div>

    <!-- 2. Top 10 platos (Barras Horizontales) -->
    <div class="card p-4">
        <h2 class="card-title mb-4">🔥 Top 10 Platos más vendidos</h2>
        <canvas id="topPlatosChart"></canvas>
    </div>

    <!-- 3. Ventas por categoría (Circular) -->
    <div class="card p-4">
        <h2 class="card-title mb-4">🍕 Ventas por Categoría</h2>
        <div class="relative w-full max-w-[300px] mx-auto">
            <canvas id="ventasCatChart"></canvas>
        </div>
    </div>

    <!-- 4. Métodos de pago (Dona) -->
    <div class="card p-4">
        <h2 class="card-title mb-4">💳 Métodos de Pago</h2>
        <div class="relative w-full max-w-[300px] mx-auto">
            <canvas id="metodosPagoChart"></canvas>
        </div>
    </div>

    <!-- 5. Pedidos por hora (Barras) -->
    <div class="card p-4">
        <h2 class="card-title mb-4">⏰ Pedidos por Hora (Hoy)</h2>
        <canvas id="pedidosHoraChart"></canvas>
    </div>

    <!-- 7. Estado actual de pedidos (Dona) -->
    <div class="card p-4">
        <h2 class="card-title mb-4">📋 Estado de Pedidos (Hoy)</h2>
        <div class="relative w-full max-w-[300px] mx-auto">
            <canvas id="estadoPedidosChart"></canvas>
        </div>
    </div>
</div>

<!-- 6. Rendimiento de los Meseros -->
<div class="card mb-8">
    <div class="card-header">
        <h2 class="card-title">🏃‍♂️ Rendimiento de Meseros (Mes Actual)</h2>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Mesero</th>
                    <th class="text-right">Pedidos Atendidos</th>
                    <th class="text-right">Total Vendido</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rendimientoMeseros as $rm)
                <tr>
                    <td class="font-bold">{{ $rm->mesero }}</td>
                    <td class="text-right"><span class="badge badge-info">{{ $rm->cantidad_pedidos }}</span></td>
                    <td class="text-right font-black text-brand">S/ {{ number_format($rm->total_vendido, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="3" class="text-center text-text-muted py-4">No hay ventas registradas este mes.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pedidos Recientes -->
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Últimos 10 Pedidos Registrados</h2>
        <a href="{{ route('admin.pedidos.index') }}" class="btn btn-ghost text-xs">Ver todos</a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th># ID</th>
                    <th>Fecha / Hora</th>
                    <th>Mesa</th>
                    <th>Mesero</th>
                    <th>Total</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pedidos_recientes as $pedido)
                <tr>
                    <td class="font-bold">#{{ $pedido->id }}</td>
                    <td>{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                    <td>Mesa {{ $pedido->mesa->numero }}</td>
                    <td>{{ $pedido->mesero->name }}</td>
                    <td class="font-bold text-brand">S/ {{ number_format($pedido->total, 2) }}</td>
                    <td>
                        <span class="badge {{ $pedido->estado == 'atendido' ? 'badge-success' : ($pedido->estado == 'cancelado' ? 'badge-danger' : 'badge-warning') }}">
                            {{ str_replace('_', ' ', $pedido->estado) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<script>
    // Configuración general de color de fuentes para Chart.js
    Chart.defaults.color = '#9ca3af'; // text-text-muted
    Chart.defaults.font.family = "'Inter', sans-serif";

    // 1. Ventas por Día (Líneas)
    const ventasDiaCtx = document.getElementById('ventasDiaChart');
    new Chart(ventasDiaCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode(array_keys($chartVentasDia)) !!},
            datasets: [{
                label: 'Ventas (S/)',
                data: {!! json_encode(array_values($chartVentasDia)) !!},
                borderColor: '#e11d48', // brand color
                backgroundColor: 'rgba(225, 29, 72, 0.1)',
                borderWidth: 3,
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });

    // 2. Top Platos (Barras Horizontales)
    const topPlatosCtx = document.getElementById('topPlatosChart');
    const topPlatosData = @json($topProductos);
    new Chart(topPlatosCtx, {
        type: 'bar',
        data: {
            labels: topPlatosData.map(p => p.nombre),
            datasets: [{
                label: 'Unidades Vendidas',
                data: topPlatosData.map(p => p.total_vendido),
                backgroundColor: '#fbbf24', // warning color
                borderRadius: 4
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: { legend: { display: false } }
        }
    });

    // 3. Ventas por Categoría (Pie)
    const ventasCatCtx = document.getElementById('ventasCatChart');
    const ventasCatData = @json($ventasCategoria);
    new Chart(ventasCatCtx, {
        type: 'pie',
        data: {
            labels: ventasCatData.map(c => c.nombre),
            datasets: [{
                data: ventasCatData.map(c => c.total),
                backgroundColor: ['#e11d48', '#fbbf24', '#22c55e', '#3b82f6', '#a855f7'],
                borderWidth: 0
            }]
        },
        options: { responsive: true }
    });

    // 4. Métodos de Pago (Dona)
    const metodosPagoCtx = document.getElementById('metodosPagoChart');
    const metodosPagoData = @json($metodosPago);
    new Chart(metodosPagoCtx, {
        type: 'doughnut',
        data: {
            labels: metodosPagoData.map(m => m.metodo_pago.toUpperCase()),
            datasets: [{
                data: metodosPagoData.map(m => m.cantidad),
                backgroundColor: ['#3b82f6', '#22c55e', '#e11d48', '#f59e0b'],
                borderWidth: 0
            }]
        },
        options: { responsive: true, cutout: '65%' }
    });

    // 5. Pedidos por Hora (Barras)
    const pedidosHoraCtx = document.getElementById('pedidosHoraChart');
    new Chart(pedidosHoraCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($chartPedidosHora)) !!},
            datasets: [{
                label: 'Pedidos',
                data: {!! json_encode(array_values($chartPedidosHora)) !!},
                backgroundColor: '#3b82f6', // info color
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });

    // 7. Estado Actual de Pedidos (Dona)
    const estadoPedidosCtx = document.getElementById('estadoPedidosChart');
    const estadoPedidosData = @json($estadoPedidos);
    
    // Map colors according to state
    const bgColors = estadoPedidosData.map(e => {
        if(e.estado == 'atendido') return '#22c55e'; // success
        if(e.estado == 'cancelado') return '#ef4444'; // danger
        if(e.estado == 'listo') return '#3b82f6'; // info
        if(e.estado == 'en_preparacion') return '#eab308'; // warning
        return '#6b7280'; // pendiente o default
    });

    new Chart(estadoPedidosCtx, {
        type: 'doughnut',
        data: {
            labels: estadoPedidosData.map(e => e.estado.toUpperCase().replace('_', ' ')),
            datasets: [{
                data: estadoPedidosData.map(e => e.cantidad),
                backgroundColor: bgColors,
                borderWidth: 0
            }]
        },
        options: { responsive: true, cutout: '65%' }
    });
</script>
@endsection
