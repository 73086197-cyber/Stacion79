@extends('layouts.mesero')
@section('content')

{{-- ── Encabezado ─────────────────────────────────────────────────── --}}
<div class="mb-4 flex items-center gap-3">
    <a href="{{ route('mesero.dashboard') }}" class="btn btn-ghost" style="padding:.4rem .6rem;">← Mesas</a>
    <h2 class="section-title mb-0">MESA {{ $mesa->numero }}</h2>
</div>

{{-- ── Tarjeta de estado de la mesa ───────────────────────────────── --}}
<div class="card mb-4 p-4 flex items-center justify-between">
    <div>
        <div class="text-text-muted text-xs uppercase font-bold mb-1">Estado</div>
        <span class="badge text-sm
            {{ $mesa->estado === 'disponible' ? 'badge-success' :
              ($mesa->estado === 'ocupada'    ? 'badge-danger'  : 'badge-warning') }}">
            {{ ucfirst($mesa->estado) }}
        </span>
    </div>
    @if($mesa->reservaActiva)
    <div class="text-right">
        <div class="text-text-muted text-xs uppercase font-bold mb-1">Reservada para</div>
        <div class="font-bold">{{ $mesa->reservaActiva->nombre_completo }}</div>
        <div class="text-xs text-text-muted">{{ $mesa->reservaActiva->hora_reserva }} · DNI: {{ $mesa->reservaActiva->dni_cliente }}</div>
    </div>
    @endif
</div>

{{-- ════════════════════════════════════════════════════════════
     ESTADO 1: Mesa OCUPADA — Muestra el pedido activo
     ════════════════════════════════════════════════════════════ --}}
@if($mesa->pedidoActivo)
<div x-data="mesaInterna({{ $mesa->pedidoActivo->id }}, '{{ $mesa->pedidoActivo->estado }}', '{{ str_replace('_', ' ', $mesa->pedidoActivo->estado) }}')">

    {{-- Alerta reactiva: pedido listo --}}
    <template x-if="estado === 'listo'">
        <div class="mb-4 p-4 rounded-xl text-center font-black text-lg animate-pulse"
             style="background:rgba(34,197,94,.15);border:2px solid var(--success);color:var(--success);">
            ✅ ¡PEDIDO LISTO EN COCINA! Ya puedes entregar y cobrar.
        </div>
    </template>

    <div class="card mb-4">
        <div class="p-4 border-b border-outline flex justify-between items-center">
            <h3 class="font-bold text-lg">Pedido #{{ $mesa->pedidoActivo->id }}</h3>
            <span class="badge" :class="getBadgeClass(estado)" x-text="estadoTexto"></span>
        </div>

        {{-- Ítems del pedido --}}
        @if($mesa->pedidoActivo->cliente_nombre)
        <div class="px-4 pt-3 pb-1 text-sm">
            <span class="text-text-muted">Cliente:</span>
            <strong class="text-white ml-1">{{ $mesa->pedidoActivo->cliente_nombre }}</strong>
        </div>
        @endif

        @foreach($mesa->pedidoActivo->detalles as $detalle)
        <div class="order-row px-4">
            <div class="or-num" style="font-size:.8rem;">{{ $detalle->cantidad }}x</div>
            <div class="or-info">
                <div class="or-title">{{ $detalle->producto->nombre }}</div>
                <div class="or-meta">S/ {{ number_format($detalle->precio, 2) }} c/u</div>
            </div>
            <div class="or-total">S/ {{ number_format($detalle->subtotal, 2) }}</div>
        </div>
        @endforeach

        @if($mesa->pedidoActivo->notas)
        <div class="mx-4 mb-3 p-3 rounded-lg text-sm" style="background:rgba(139,0,26,.1);border-left:3px solid var(--brand);">
            <strong>⚠️ Nota cocina:</strong> {{ $mesa->pedidoActivo->notas }}
        </div>
        @endif

        <div class="p-4 border-t border-outline flex justify-between items-center" style="background:rgba(0,0,0,.15)">
            <span class="font-bold text-lg">TOTAL</span>
            <span class="font-black text-2xl text-brand">S/ {{ number_format($mesa->pedidoActivo->total, 2) }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-3 mb-8">

        {{-- Ver detalle completo --}}
        <a href="{{ route('mesero.pedidos.show', $mesa->pedidoActivo) }}"
           class="btn btn-primary btn-full btn-lg">
            📋 Ver Detalle Completo →
        </a>

        {{-- Modificar pedido --}}
        @if(! $mesa->pedidoActivo->estaFinalizado())
        <a href="{{ route('mesero.pedidos.edit', $mesa->pedidoActivo) }}"
           class="btn btn-ghost btn-full">
            ✏️ Modificar Pedido
        </a>
        @endif

        {{-- Cobrar --}}
        @if(! $mesa->pedidoActivo->pago && ! $mesa->pedidoActivo->estaFinalizado())
        <a href="{{ route('mesero.pagos.create', $mesa->pedidoActivo) }}"
           class="btn btn-success btn-full btn-lg">
            💵 Cobrar — S/ {{ number_format($mesa->pedidoActivo->total, 2) }}
        </a>
        @endif

        {{-- Cancelar pedido --}}
        @if($mesa->pedidoActivo->estado === 'pendiente')
        <form action="{{ route('mesero.pedidos.cancelar', $mesa->pedidoActivo) }}" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-danger btn-full"
                    onclick="return confirm('¿Cancelar pedido? La mesa quedará libre.');">
                ✕ Cancelar Pedido
            </button>
        </form>
        @endif

        {{-- Boleta (si ya pagó) --}}
        @if($mesa->pedidoActivo->pago)
        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('mesero.boleta.pdf', $mesa->pedidoActivo) }}" class="btn btn-primary btn-full">📄 PDF</a>
            <a href="{{ route('mesero.pos.print', $mesa->pedidoActivo) }}" target="_blank" class="btn btn-ghost btn-full">🖨️ POS</a>
        </div>
        @endif
    </div>

    <script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('mesaInterna', (pedidoId, initialEstado, initialTexto) => ({
            pedidoId: pedidoId,
            estado: initialEstado,
            estadoTexto: initialTexto,

            init() {
                // Polling cada 5 s para sincronizar con cocina
                setInterval(() => this.pollEstado(), 5000);
            },

            async pollEstado() {
                try {
                    const res = await fetch(`/mesero/polling/pedido/${this.pedidoId}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    if (!data.error) {
                        this.estado     = data.estado;
                        this.estadoTexto = data.estado_texto;
                    }
                } catch (e) {
                    console.error('Error polling pedido', e);
                }
            },

            getBadgeClass(est) {
                if (est === 'listo' || est === 'atendido') return 'badge-success';
                if (est === 'en_preparacion')              return 'badge-warning';
                if (est === 'cancelado')                   return 'badge-danger';
                return 'badge-muted';
            }
        }));
    });
    </script>
</div>

{{-- ════════════════════════════════════════════════════════════
     ESTADO 2: Mesa DISPONIBLE — Botón directo a nuevo pedido
     ════════════════════════════════════════════════════════════ --}}
@elseif($mesa->estado === 'disponible')
<div class="empty-state mb-4">
    <span class="es-icon">🪑</span>
    <span class="es-text">Mesa disponible. Regístrala para comenzar el servicio.</span>
</div>
<div class="grid grid-cols-1 gap-3">
    <a href="{{ route('mesero.pedidos.create', ['mesa_id' => $mesa->id]) }}"
       class="btn btn-primary btn-full btn-lg">
        + Registrar Nuevo Pedido
    </a>
    <a href="{{ route('mesero.dashboard') }}" class="btn btn-ghost btn-full">
        ← Volver al Panel
    </a>
</div>

{{-- ════════════════════════════════════════════════════════════
     ESTADO 3: Mesa RESERVADA — Verificación obligatoria de DNI
     ════════════════════════════════════════════════════════════ --}}
@elseif($mesa->estado === 'reservada')
<div x-data="dniVerificacion({{ $mesa->id }})">

    <div class="card mb-4 p-4" style="border-left:4px solid var(--warning);">
        <h3 class="font-bold text-lg mb-1">🔖 Mesa con Reserva Activa</h3>
        <p class="text-text-muted text-sm">
            Para registrar el pedido, debes verificar que el cliente que llegó coincida con el DNI registrado en la reserva.
        </p>
    </div>

    {{-- Campo de verificación DNI --}}
    <div class="card p-5 mb-4">
        <label class="form-label">DNI del Cliente</label>
        <input type="text"
               x-model="dniInput"
               x-ref="dniInput"
               class="form-input font-mono text-center text-2xl tracking-widest mb-4"
               placeholder="Ej: 12345678"
               maxlength="15"
               @keydown.enter="verificar()">

        {{-- Error --}}
        <div x-show="error" x-cloak
             class="mb-4 p-3 rounded-lg text-sm font-bold"
             style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:var(--danger);">
            ❌ <span x-text="error"></span>
        </div>

        {{-- Éxito --}}
        <div x-show="exito" x-cloak
             class="mb-4 p-3 rounded-lg text-sm font-bold"
             style="background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.3);color:var(--success);">
            ✅ <span x-text="mensajeExito"></span>
        </div>

        <button @click="verificar()"
                class="btn btn-primary btn-full btn-lg"
                :disabled="loading">
            <span x-show="!loading">Verificar DNI y Continuar</span>
            <span x-show="loading">Verificando...</span>
        </button>
    </div>

    {{-- Botón para proceder (solo aparece si DNI verificado) --}}
    <template x-if="exito">
        <a :href="`/mesero/pedidos/create?mesa_id={{ $mesa->id }}&dni_verificado=${encodeURIComponent(dniInput)}`"
           class="btn btn-success btn-full btn-lg text-center block mb-4">
            ▶️ Registrar Pedido para esta Mesa
        </a>
    </template>

    <a href="{{ route('mesero.dashboard') }}" class="btn btn-ghost btn-full">
        ← Volver al Panel de Mesas
    </a>

    <script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('dniVerificacion', (mesaId) => ({
            mesaId: mesaId,
            dniInput: '',
            error: '',
            exito: false,
            mensajeExito: '',
            loading: false,

            async verificar() {
                if (!this.dniInput.trim()) {
                    this.error = 'Por favor ingresa el DNI del cliente.';
                    return;
                }
                this.loading = true;
                this.error   = '';
                this.exito   = false;

                try {
                    const res = await fetch(`/mesero/mesas/${this.mesaId}/verificar-dni`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept':       'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ dni: this.dniInput }),
                    });
                    const data = await res.json();

                    if (data.valido) {
                        this.exito        = true;
                        this.mensajeExito = data.mensaje;
                    } else {
                        this.error = data.mensaje;
                    }
                } catch (e) {
                    this.error = 'Error de conexión. Verifica que el servidor esté activo.';
                } finally {
                    this.loading = false;
                }
            }
        }));
    });
    </script>
</div>
@endif

@endsection
