@extends('layouts.mesero')
@section('content')
<div class="flex justify-between items-center mb-4">
    <h2 class="section-title mb-0">HISTORIAL DE PEDIDOS</h2>
    <a href="{{ route('mesero.pedidos.create') }}" class="btn btn-primary" style="padding: .4rem .8rem; font-size: .8rem;">+ Nuevo</a>
</div>

@if($pedidos->isEmpty())
    <div class="empty-state">
        <span class="es-icon">📋</span>
        <span class="es-text">Aún no has registrado pedidos.</span>
    </div>
@else
    <div class="card mb-4">
        <div class="px-3 py-1">
            @foreach($pedidos as $pedido)
                <div class="order-row" onclick="window.location='{{ route('mesero.pedidos.show', $pedido->id) }}'" style="cursor:pointer">
                    <div class="or-num">{{ $pedido->mesa->numero }}</div>
                    <div class="or-info">
                        <div class="or-title">Pedido #{{ $pedido->id }}</div>
                        <div class="or-meta">
                            <span class="badge {{ $pedido->estado == 'atendido' ? 'badge-success' : ($pedido->estado == 'cancelado' ? 'badge-danger' : 'badge-warning') }}">
                                {{ str_replace('_', ' ', $pedido->estado) }}
                            </span>
                            • {{ $pedido->created_at->format('H:i') }}
                        </div>
                    </div>
                    <div class="or-total">S/ {{ $pedido->total }}</div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="mt-4">
        {{ $pedidos->links('pagination::tailwind') }}
    </div>
@endif
@endsection
