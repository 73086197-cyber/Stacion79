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
        @if($pedido->cliente_nombre)
            <div class="mt-2 text-sm text-text-muted">
                Cliente asignado: <strong class="text-white">{{ $pedido->cliente_nombre }}</strong>
            </div>
        @endif
        @if($pedido->notas)
            <div class="mt-2 p-3 rounded-lg text-sm" style="background:rgba(139,0,26,.08);border-left:3px solid var(--primary);">
                <strong>Nota para cocina:</strong> {{ $pedido->notas }}
            </div>
        @endif
    </div>

    {{-- Ítems del pedido --}}
    <div class="px-3 py-1">
        @foreach($pedido->detalles as $detalle)
            <div class="order-row">
                <div class="or-num" style="font-size:.8rem;">{{ $detalle->cantidad }}x</div>
                <div class="or-info">
                    <div class="or-title">{{ $detalle->producto->nombre }}</div>
                    <div class="or-meta">S/ {{ number_format($detalle->precio, 2) }} c/u</div>
                </div>
                <div class="or-total">S/ {{ number_format($detalle->subtotal, 2) }}</div>
            </div>
        @endforeach
    </div>

    <div class="p-4 border-t border-outline flex justify-between items-center" style="background:rgba(0,0,0,.15)">
        <span class="font-bold text-lg">TOTAL</span>
        <span class="font-black text-2xl text-brand">S/ {{ number_format($pedido->total, 2) }}</span>
    </div>
</div>

{{-- Pago realizado --}}
@if($pedido->pago)
<div class="card mb-4 p-4">
    <div class="font-bold text-sm uppercase text-text-muted mb-2">Pago Registrado</div>
    <div class="flex justify-between">
        <span>Método: <strong class="uppercase">{{ str_replace('_', ' ', $pedido->pago->metodo_pago) }}</strong></span>
        @if($pedido->pago->monto_recibido)
        <span>Recibido: <strong>S/ {{ number_format($pedido->pago->monto_recibido, 2) }}</strong></span>
        @endif
    </div>
</div>
@endif

<div class="grid grid-cols-1 gap-3 mb-8">

    {{-- Modificar pedido (si no está finalizado) --}}
    @if(! $pedido->estaFinalizado())
        <a href="{{ route('mesero.pedidos.edit', $pedido) }}" class="btn btn-ghost btn-full btn-lg">
            ✏️ Modificar Pedido
        </a>
    @endif

    {{-- Estado listo: resaltar para el mesero --}}
    @if($pedido->estado === 'listo')
        <div class="p-4 rounded-xl text-center font-black text-xl animate-pulse"
             style="background:rgba(34,197,94,.15); border: 2px solid var(--success); color: var(--success);">
            ✅ ¡PEDIDO LISTO! El pedido está listo en cocina. Puedes proceder al cobro.
        </div>
    @endif

    @if($pedido->estado == 'pendiente')
        <form action="{{ route('mesero.pedidos.cancelar', $pedido) }}" method="POST" class="w-full">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-danger btn-full btn-lg" onclick="return confirm('¿Seguro que deseas cancelar este pedido? La mesa quedará libre.');">
                ✕ Cancelar Pedido
            </button>
        </form>
    @endif

    @if(!$pedido->estaFinalizado() && !$pedido->pago)
        <a href="{{ route('mesero.pagos.create', $pedido) }}" class="btn btn-success btn-full btn-lg">
            💵 Ir a Cobrar — S/ {{ number_format($pedido->total, 2) }}
        </a>
    @endif
    
    @if($pedido->pago)
        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('mesero.boleta.pdf', $pedido) }}" class="btn btn-primary btn-full">
                📄 Descargar PDF
            </a>
            <a href="{{ route('mesero.pos.print', $pedido) }}" target="_blank" class="btn btn-ghost btn-full">
                🖨️ Imprimir POS
            </a>
        </div>
    @endif
</div>
@endsection
