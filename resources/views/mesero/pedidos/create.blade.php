@extends('layouts.mesero')
@section('content')
<div x-data="orderCart()" class="relative">
    <h2 class="section-title">NUEVO PEDIDO</h2>

    <form id="orderForm" action="{{ route('mesero.pedidos.store') }}" method="POST">
        @csrf
        <div class="mb-5">
            <label class="form-label">Mesa</label>
            <select name="mesa_id" class="form-input form-select" required>
                <option value="" disabled selected>Seleccione una mesa...</option>
                @foreach($mesas as $mesa)
                    <option value="{{ $mesa->id }}" {{ request('mesa') == $mesa->id ? 'selected' : '' }}>
                        Mesa {{ $mesa->numero }} ({{ ucfirst($mesa->estado) }})
                    </option>
                @endforeach
            </select>
        </div>

        <h2 class="section-title mt-6">MENÚ</h2>

        <!-- Categorías Pills -->
        <div class="cat-pills mb-4">
            <button type="button" class="cat-pill active" @click="activeCategory = 'Todos'" :class="{ 'active': activeCategory === 'Todos' }">Todos</button>
            @foreach($productos as $categoria => $prods)
                <button type="button" class="cat-pill" @click="activeCategory = '{{ $categoria }}'" :class="{ 'active': activeCategory === '{{ $categoria }}' }">{{ $categoria }}</button>
            @endforeach
        </div>

        <!-- Lista de Productos -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-8">
            @foreach($productos as $categoria => $prods)
                <template x-if="activeCategory === 'Todos' || activeCategory === '{{ $categoria }}'">
                    <div class="contents">
                        @foreach($prods as $producto)
                            <div class="product-card" :class="{ 'selected': cart.hasOwnProperty({{ $producto->id }}) }">
                                <div class="prod-img">
                                    @if($producto->imagen)
                                        <img src="{{ asset('storage/'.$producto->imagen) }}" alt="{{ $producto->nombre }}" class="w-full h-full object-cover rounded-md">
                                    @else
                                        🍽️
                                    @endif
                                </div>
                                <div class="prod-info">
                                    <div class="prod-name">{{ $producto->nombre }}</div>
                                    <div class="prod-price">S/ {{ number_format($producto->precio, 2) }}</div>
                                </div>
                                <div class="qty-control">
                                    <button type="button" class="qty-btn minus" @click="removeFromCart({{ $producto->id }})" x-show="cart[{{ $producto->id }}]" style="display: none;">-</button>
                                    <span class="qty-display" x-text="cart[{{ $producto->id }}]?.qty || 0" x-show="cart[{{ $producto->id }}]" style="display: none;"></span>
                                    <button type="button" class="qty-btn plus" @click="addToCart({{ $producto->id }}, '{{ addslashes($producto->nombre) }}', {{ $producto->precio }})">+</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </template>
            @endforeach
        </div>

        @if(request('dni_verificado'))
            <input type="hidden" name="dni_verificado" value="{{ request('dni_verificado') }}">
        @endif

        <!-- Inputs ocultos para enviar datos de cart en form submit -->
        <template x-for="(item, index) in Object.entries(cart).map(([k,v])=>({id:k, ...v}))" :key="item.id">
            <div>
                <input type="hidden" :name="'productos['+index+'][id]'" :value="item.id">
                <input type="hidden" :name="'productos['+index+'][cantidad]'" :value="item.qty">
            </div>
        </template>

        <div class="mb-5" x-show="Object.keys(cart).length > 0" style="display: none;">
            <label class="form-label">Notas para cocina (Opcional)</label>
            <textarea name="notas" class="form-input" rows="2" placeholder="Ej: Sin cebolla, carne bien cocida..."></textarea>
        </div>
    </form>

    <!-- Floating Cart Button -->
    <button type="button" class="float-cart" x-show="Object.keys(cart).length > 0" @click="modalOpen = true" style="display: none;">
        🛒
        <span class="cart-count" x-text="Object.values(cart).reduce((sum, item) => sum + item.qty, 0)"></span>
    </button>

    <!-- Resumen/Carrito Modal -->
    <div class="modal-overlay" x-show="modalOpen" style="display: none;" @click.self="modalOpen = false">
        <div class="modal-sheet">
            <div class="modal-handle" @click="modalOpen = false"></div>
            <h2 class="text-lg font-bold mb-4">Resumen de Pedido</h2>
            
            <div class="mb-4 max-h-60 overflow-y-auto">
                <template x-for="(item, id) in cart" :key="id">
                    <div class="flex justify-between items-center py-3 border-b border-surface-3">
                        <div class="flex-1">
                            <span class="font-bold" x-text="item.qty + 'x ' + item.name"></span>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="font-bold text-brand">
                                S/ <span x-text="(item.price * item.qty).toFixed(2)"></span>
                            </div>
                            <!-- Botones en modal para ajustar rápido -->
                            <div class="flex gap-2">
                                <button type="button" @click="removeFromCart(id)" class="w-8 h-8 rounded bg-surface-3 font-bold text-lg leading-none">-</button>
                                <button type="button" @click="addToCart(id, item.name, item.price)" class="w-8 h-8 rounded bg-brand text-white font-bold text-lg leading-none">+</button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <div class="flex justify-between items-center mb-6 font-bold text-xl px-2">
                <span>Total:</span>
                <span class="text-brand">S/ <span x-text="total.toFixed(2)"></span></span>
            </div>

            <button type="submit" form="orderForm" class="btn btn-primary btn-full btn-lg" :disabled="Object.keys(cart).length === 0">
                Enviar a Cocina
            </button>
            <button type="button" class="btn btn-ghost btn-full mt-2" @click="modalOpen = false">
                Seguir agregando
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('orderCart', () => ({
            activeCategory: 'Todos',
            cart: {},
            modalOpen: false,

            get total() {
                let sum = 0;
                for (const id in this.cart) {
                    sum += this.cart[id].price * this.cart[id].qty;
                }
                return sum;
            },

            addToCart(id, name, price) {
                if (this.cart[id]) {
                    this.cart[id].qty++;
                } else {
                    this.cart[id] = { name, price, qty: 1 };
                }
            },

            removeFromCart(id) {
                if (this.cart[id]) {
                    this.cart[id].qty--;
                    if (this.cart[id].qty <= 0) {
                        delete this.cart[id];
                    }
                }
            }
        }))
    });
</script>
@endsection