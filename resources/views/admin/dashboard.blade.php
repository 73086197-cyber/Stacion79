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

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Platos Más Vendidos -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">🔥 Platos Más Vendidos</h2>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th class="text-right">Unidades Vendidas</th>
                        <th class="text-right">Total Ingresos</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topProductos as $tp)
                    <tr>
                        <td class="font-bold">{{ $tp->nombre }}</td>
                        <td class="text-right"><span class="badge badge-success">{{ $tp->total_vendido }}</span></td>
                        <td class="text-right text-brand font-bold">S/ {{ number_format($tp->total_ingreso, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center text-text-muted py-4">No hay datos suficientes</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Platos Menos Vendidos -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">📉 Platos Menos Vendidos (Requieren atención)</h2>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th class="text-right">Unidades Vendidas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peoresProductos as $pp)
                    <tr>
                        <td class="font-bold">{{ $pp->nombre }}</td>
                        <td class="text-right"><span class="badge badge-danger">{{ $pp->total_vendido }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="2" class="text-center text-text-muted py-4">No hay datos suficientes</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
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
@endsection
