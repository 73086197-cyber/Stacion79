@extends('layouts.mesero')
@section('content')

<div x-data="mesaBoard()">

    {{-- ── Estado de Mesas ──────────────────────────────────────────── --}}
    <h2 class="section-title">ESTADO DE MESAS</h2>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3 mb-6">
        
        <template x-for="mesa in mesas" :key="mesa.id">
            <div class="mesa-card" :class="mesa.estado"
                 @click="abrirMesa(mesa)">
                <div class="mesa-dot"></div>
                <span class="mesa-num" x-text="mesa.numero"></span>
                <span class="mesa-estado">
                    <template x-if="mesa.estado === 'disponible'"><span>Disponible</span></template>
                    <template x-if="mesa.estado === 'ocupada'"><span>Ocupada</span></template>
                    <template x-if="mesa.estado === 'reservada'"><span>🔖 Reservada</span></template>
                </span>
                
                <template x-if="mesa.tiene_reserva">
                    <span style="font-size:.6rem; color: var(--warning); font-weight:700; text-align:center;" x-text="mesa.reserva_hora"></span>
                </template>
                <template x-if="mesa.pedido_total">
                    <span style="font-size:.65rem; color: var(--brand); font-weight:700;" x-text="'S/ ' + mesa.pedido_total"></span>
                </template>
            </div>
        </template>
    </div>


    {{-- ── Mis Pedidos Activos ───────────────────────────────────────── --}}
    <h2 class="section-title mt-8">MIS PEDIDOS ACTIVOS</h2>
    <template x-if="pedidos.length === 0">
        <div class="empty-state">
            <span class="es-icon">📝</span>
            <span class="es-text">No tienes pedidos activos en este momento.</span>
        </div>
    </template>
    
    <template x-if="pedidos.length > 0">
        <div class="card">
            <div class="px-3 py-1">
                <template x-for="pedido in pedidos" :key="pedido.id">
                    <div class="order-row" @click="window.location='/mesero/pedidos/' + pedido.id" style="cursor:pointer"
                         :class="{'animate-pulse bg-success/10': pedido.estado === 'listo'}">
                        <div class="or-num" x-text="'M' + pedido.mesa_numero"></div>
                        <div class="or-info">
                            <div class="or-title">Pedido #<span x-text="pedido.id"></span></div>
                            <div class="or-meta">
                                <span class="badge" :class="pedido.estado_badge" x-text="pedido.estado_texto"></span>
                                · <span x-text="pedido.items_count"></span> ítems · <span x-text="pedido.hora"></span>
                            </div>
                        </div>
                        <div class="or-total" x-text="'S/ ' + pedido.total"></div>
                    </div>
                </template>
            </div>
        </div>
    </template>

</div>

@php
$mesasJson = $mesas->map(function ($mesa) {
    return [
        'id'           => $mesa->id,
        'numero'       => $mesa->numero,
        'estado'       => $mesa->estado,
        'tiene_reserva'=> $mesa->reservaActiva ? true : false,
        'reserva_hora' => $mesa->reservaActiva ? $mesa->reservaActiva->hora_reserva : null,
        'pedido_total' => $mesa->pedidoActivo ? number_format($mesa->pedidoActivo->total, 2) : null,
    ];
});
$pedidosJson = $mis_pedidos->map(function ($pedido) {
    return [
        'id'          => $pedido->id,
        'mesa_numero' => $pedido->mesa->numero,
        'estado'      => $pedido->estado,
        'estado_badge'=> $pedido->estado === 'listo' ? 'badge-success' : ($pedido->estado === 'en_preparacion' ? 'badge-warning' : 'badge-muted'),
        'estado_texto'=> str_replace('_', ' ', $pedido->estado),
        'items_count' => $pedido->detalles->count(),
        'hora'        => $pedido->created_at->format('H:i'),
        'total'       => number_format($pedido->total, 2),
    ];
});
@endphp

<script>
function mesaBoard() {
    return {
        mesas:   @json($mesasJson),
        pedidos: @json($pedidosJson),

        init() {
            // Polling cada 5 s — actualiza mesas y pedidos en tiempo real
            setInterval(() => this.fetchEstados(), 5000);
        },

        async fetchEstados() {
            try {
                const res  = await fetch('/mesero/polling/dashboard', { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                this.mesas   = data.mesas;
                this.pedidos = data.mis_pedidos;
            } catch (e) {
                console.error('Error polling dashboard:', e);
            }
        },

        /**
         * Cualquier clic en una mesa navega a su vista detallada.
         * La lógica de DNI, nuevo pedido, etc. vive dentro de esa vista.
         */
        abrirMesa(mesa) {
            window.location = `/mesero/mesas/${mesa.id}`;
        }
    };
}
</script>
@endsection

