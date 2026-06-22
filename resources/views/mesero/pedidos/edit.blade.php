@extends('layouts.mesero')
@section('content')

<div class="mb-4 flex items-center gap-3">
    <a href="{{ route('mesero.dashboard') }}" class="btn btn-ghost" style="padding:.4rem .6rem;">← Mesas</a>
    <h2 class="section-title mb-0">MODIFICAR PEDIDO #{{ $pedido->id }} — Mesa {{ $pedido->mesa->numero }}</h2>
</div>

{{-- Estado actual del pedido --}}
<div class="card mb-4 p-4 flex items-center justify-between">
    <div>
        <div class="text-text-muted text-xs uppercase font-bold mb-1">Estado actual</div>
        <span class="badge {{ $pedido->estado === 'en_preparacion' ? 'badge-warning' : 'badge-muted' }} text-sm">
            {{ str_replace('_', ' ', $pedido->estado) }}
        </span>
        @if($pedido->estado === 'en_preparacion')
            <p class="text-warning text-xs mt-2">⚠️ El pedido ya está en preparación. Al modificarlo se reenviará a cocina como pendiente.</p>
        @endif
    </div>
    <div class="font-bold text-2xl text-brand">S/ {{ number_format($pedido->total, 2) }}</div>
</div>

<form action="{{ route('mesero.pedidos.update', $pedido) }}" method="POST"
      x-data="carrito({{ json_encode($pedido->detalles->map(fn($d) => ['id' => $d->producto_id, 'nombre' => $d->producto->nombre, 'precio' => (float)$d->precio, 'cantidad' => $d->cantidad])) }})">
    @csrf
    @method('PUT')

    {{-- Nota --}}
    <div class="mb-4">
        <label class="form-label">Nota para cocina</label>
        <input type="text" name="notas" class="form-input" placeholder="Ej: Sin cebolla, extra salsa..."
               value="{{ old('notas', $pedido->notas) }}">
    </div>

    {{-- Pestañas de categorías --}}
    <div class="cat-pills mb-3">
        <button type="button" @click="categoriaActual=''" :class="categoriaActual==='' ? 'active':''" class="cat-pill">
            Todos
        </button>
        @foreach($productos as $categoria => $items)
        <button type="button" @click="categoriaActual='{{ $categoria }}'"
                :class="categoriaActual==='{{ $categoria }}' ? 'active':''" class="cat-pill">
            {{ $categoria }}
        </button>
        @endforeach
    </div>

    {{-- Lista de productos --}}
    <div class="grid grid-cols-1 gap-2 mb-4">
        @foreach($productos as $categoria => $items)
            @foreach($items as $producto)
            <div class="product-card" :class="enCarrito({{ $producto->id }}) ? 'selected' : ''"
                 x-show="categoriaActual==='' || categoriaActual==='{{ $categoria }}'">
                <div class="prod-img">{{ mb_substr($producto->nombre, 0, 1) }}</div>
                <div class="prod-info">
                    <div class="prod-name">{{ $producto->nombre }}</div>
                    <div class="prod-price">S/ {{ number_format($producto->precio, 2) }}</div>
                </div>
                <div class="qty-control">
                    <button type="button" class="qty-btn minus"
                            @click="disminuir({{ $producto->id }})">−</button>
                    <span class="qty-display" x-text="cantidadEn({{ $producto->id }})">0</span>
                    <button type="button" class="qty-btn plus"
                            @click="aumentar({{ $producto->id }}, '{{ addslashes($producto->nombre) }}', {{ $producto->precio }})">+</button>
                </div>
            </div>
            @endforeach
        @endforeach
    </div>

    {{-- Resumen del carrito --}}
    <template x-if="carrito.length > 0">
        <div class="card mb-4">
            <div class="p-4 border-b border-outline">
                <div class="font-bold text-sm uppercase text-text-muted mb-2">Resumen del pedido</div>
                <template x-for="item in carrito" :key="item.id">
                    <div class="order-row">
                        <div class="or-num" x-text="item.cantidad + 'x'"></div>
                        <div class="or-info">
                            <div class="or-title" x-text="item.nombre"></div>
                            <div class="or-meta" x-text="'S/ ' + item.precio.toFixed(2) + ' c/u'"></div>
                        </div>
                        <div class="or-total" x-text="'S/ ' + (item.precio * item.cantidad).toFixed(2)"></div>
                    </div>
                </template>
            </div>
            <div class="p-4 flex justify-between items-center">
                <span class="font-bold">TOTAL</span>
                <span class="font-black text-2xl text-brand" x-text="'S/ ' + totalCarrito().toFixed(2)"></span>
            </div>
        </div>
    </template>

    {{-- Campos hidden para el carrito --}}
    <template x-for="(item, idx) in carrito" :key="item.id">
        <div>
            <input type="hidden" :name="'productos[' + idx + '][id]'" :value="item.id">
            <input type="hidden" :name="'productos[' + idx + '][cantidad]'" :value="item.cantidad">
        </div>
    </template>

    <div class="flex gap-3">
        <a href="{{ route('mesero.pedidos.show', $pedido) }}" class="btn btn-ghost btn-full">Cancelar</a>
        <button type="submit" class="btn btn-primary btn-full btn-lg"
                :disabled="carrito.length === 0">
            💾 Guardar Cambios
        </button>
    </div>
</form>

<script>
function carrito(inicial) {
    return {
        carrito: inicial || [],
        categoriaActual: '',

        cantidadEn(id) {
            const item = this.carrito.find(i => i.id === id);
            return item ? item.cantidad : 0;
        },
        enCarrito(id) {
            return this.carrito.some(i => i.id === id);
        },
        aumentar(id, nombre, precio) {
            const item = this.carrito.find(i => i.id === id);
            if (item) { item.cantidad++; }
            else { this.carrito.push({ id, nombre, precio, cantidad: 1 }); }
        },
        disminuir(id) {
            const idx = this.carrito.findIndex(i => i.id === id);
            if (idx === -1) return;
            if (this.carrito[idx].cantidad > 1) { this.carrito[idx].cantidad--; }
            else { this.carrito.splice(idx, 1); }
        },
        totalCarrito() {
            return this.carrito.reduce((s, i) => s + i.precio * i.cantidad, 0);
        }
    };
}
</script>
@endsection
