@extends('layouts.mesero')
@section('content')
<div class="mb-4 flex items-center gap-3">
    <a href="{{ route('mesero.pedidos.index') }}" class="btn btn-ghost" style="padding: .4rem .6rem;">← Volver</a>
    <h2 class="section-title mb-0">DETALLE DEL PEDIDO #{{ $pedido->id }}</h2>
</div>

<div class="card mb-6">
    <div class="p-4 border-b border-surface-3">
        <div class="flex justify-between items-start mb-2">
            <div>
                <div class="font-bold text-lg">Mesa {{ $pedido->mesa->numero }}</div>
                <div class="text-sm text-text-muted">{{ $pedido->created_at->format('d M, Y H:i') }}</div>
            </div>
            <span class="badge {{ $pedido->estado == 'atendido' ? 'badge-success' : ($pedido->estado == 'cancelado' ? 'badge-danger' : 'badge-warning') }}">
                {{ str_replace('_', ' ', $pedido->estado) }}
            </span>
        </div>
        @if($pedido->notas)
            <div class="mt-2 bg-surface-3 p-3 rounded-lg text-sm">
                <strong class="text-text-muted">Notas:</strong> {{ $pedido->notas }}
            </div>
        @endif
    </div>

    <div class="px-3 py-1">
        @foreach($pedido->detalles as $detalle)
            <div class="order-row">
                <div class="or-num" style="background: var(--surface-2); font-size: .8rem;">{{ $detalle->cantidad }}x</div>
                <div class="or-info">
                    <div class="or-title">{{ $detalle->producto->nombre }}</div>
                    <div class="or-meta">S/ {{ number_format($detalle->precio, 2) }} c/u</div>
                </div>
                <div class="or-total" style="font-size: .9rem;">S/ {{ number_format($detalle->subtotal, 2) }}</div>
            </div>
        @endforeach
    </div>

    <div class="p-4 border-t border-surface-3 flex justify-between items-center bg-surface-3">
        <span class="font-bold text-lg">Total</span>
        <span class="font-bold text-2xl text-brand">S/ {{ number_format($pedido->total, 2) }}</span>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-8">
    @if($pedido->estado == 'pendiente')
        <form action="{{ route('mesero.pedidos.cancelar', $pedido) }}" method="POST" class="w-full">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-danger btn-full btn-lg" onclick="return confirm('¿Seguro que deseas cancelar este pedido? La mesa quedará libre.');">
                Cancelar Pedido
            </button>
        </form>
    @endif

    @if(!$pedido->estaFinalizado())
        <a href="{{ route('mesero.pagos.create', $pedido) }}" class="btn btn-success btn-full btn-lg">
            💵 Ir a Cobrar
        </a>
    @endif
    
    @if($pedido->pago)
        <a href="{{ route('boleta.pdf', $pedido) }}" class="btn btn-primary btn-full btn-lg">
            📄 Descargar Boleta PDF
        </a>
    @endif
</div>
@endsection
