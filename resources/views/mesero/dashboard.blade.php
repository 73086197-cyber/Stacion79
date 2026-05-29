@extends('layouts.mesero')
@section('content')
<h2 class="section-title">ESTADO DE MESAS</h2>
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3 mb-6">
    @foreach($mesas as $mesa)
        <div class="mesa-card {{ $mesa->estado }}">
            <div class="mesa-dot"></div>
            <span class="mesa-num">{{ $mesa->numero }}</span>
            <span class="mesa-estado">{{ $mesa->estado }}</span>
            @if($mesa->pedidoActivo)
                <a href="{{ route('mesero.pedidos.show', $mesa->pedidoActivo->id) }}" class="mt-2 text-xs text-brand underline text-center" style="z-index: 10; position: relative;">Ver Pedido</a>
            @else
                <a href="{{ route('mesero.pedidos.create', ['mesa' => $mesa->id]) }}" class="mt-2 text-xs text-text-muted underline text-center" style="z-index: 10; position: relative;">Nuevo</a>
            @endif
        </div>
    @endforeach
</div>

<h2 class="section-title mt-8">MIS PEDIDOS ACTIVOS</h2>
@if($mis_pedidos->isEmpty())
    <div class="empty-state">
        <span class="es-icon">📝</span>
        <span class="es-text">No tienes pedidos activos.</span>
    </div>
@else
    <div class="card">
        <div class="px-3 py-1">
            @foreach($mis_pedidos as $pedido)
                <div class="order-row" onclick="window.location='{{ route('mesero.pedidos.show', $pedido->id) }}'" style="cursor:pointer">
                    <div class="or-num">{{ $pedido->mesa->numero }}</div>
                    <div class="or-info">
                        <div class="or-title">Pedido #{{ $pedido->id }}</div>
                        <div class="or-meta">{{ $pedido->estado }} • {{ $pedido->detalles->count() }} items</div>
                    </div>
                    <div class="or-total">S/ {{ $pedido->total }}</div>
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection
