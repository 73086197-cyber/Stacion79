@extends('layouts.mesero')
@section('content')
<div class="mb-4 flex items-center gap-3">
    <a href="{{ route('mesero.pedidos.show', $pedido) }}" class="btn btn-ghost" style="padding: .4rem .6rem;">← Volver</a>
    <h2 class="section-title mb-0">GESTIÓN DE PAGO</h2>
</div>

<div class="card mb-6 p-4 text-center border-brand border-2">
    <div class="text-text-muted text-sm font-bold uppercase tracking-wider mb-1">Total a cobrar</div>
    <div class="text-4xl font-extrabold text-brand">S/ {{ number_format($pedido->total, 2) }}</div>
    <div class="text-sm mt-2 text-text-muted font-medium">Mesa {{ $pedido->mesa->numero }} • Pedido #{{ $pedido->id }}</div>
</div>

<div x-data="pagoForm()">
    <form action="{{ route('mesero.pagos.store', $pedido) }}" method="POST" id="pagoForm">
        @csrf
        <h3 class="section-title">SELECCIONA MÉTODO DE PAGO</h3>
        
        <div class="flex flex-col gap-3 mb-6">
            <label class="pay-method">
                <input type="radio" name="metodo_pago" value="qr" x-model="metodo">
                <div class="pay-icon">📱</div>
                <div class="flex-1">
                    <div class="pay-label">Yape / Plin (QR)</div>
                    <div class="pay-desc">Muestra el código QR al cliente</div>
                </div>
                <div class="w-6 h-6 rounded-full border-2 border-surface-3 flex items-center justify-center mr-2" :class="{'border-brand bg-brand': metodo == 'qr'}">
                    <div class="w-2.5 h-2.5 bg-white rounded-full" x-show="metodo == 'qr'"></div>
                </div>
            </label>
            
            <label class="pay-method">
                <input type="radio" name="metodo_pago" value="transferencia" x-model="metodo">
                <div class="pay-icon">🏦</div>
                <div class="flex-1">
                    <div class="pay-label">Transferencia</div>
                    <div class="pay-desc">Datos de cuenta bancaria</div>
                </div>
                <div class="w-6 h-6 rounded-full border-2 border-surface-3 flex items-center justify-center mr-2" :class="{'border-brand bg-brand': metodo == 'transferencia'}">
                    <div class="w-2.5 h-2.5 bg-white rounded-full" x-show="metodo == 'transferencia'"></div>
                </div>
            </label>
            
            <label class="pay-method">
                <input type="radio" name="metodo_pago" value="efectivo" x-model="metodo">
                <div class="pay-icon">💵</div>
                <div class="flex-1">
                    <div class="pay-label">Efectivo</div>
                    <div class="pay-desc">Pago en billetes/monedas</div>
                </div>
                <div class="w-6 h-6 rounded-full border-2 border-surface-3 flex items-center justify-center mr-2" :class="{'border-brand bg-brand': metodo == 'efectivo'}">
                    <div class="w-2.5 h-2.5 bg-white rounded-full" x-show="metodo == 'efectivo'"></div>
                </div>
            </label>
        </div>
    </form>

    <!-- Detalles según método -->
    <div x-show="metodo === 'qr'" class="mb-6 qr-box border border-surface-3 bg-surface-2" style="display: none;" x-transition>
        <h4 class="font-bold text-white mb-2">Escanea para pagar</h4>
        <div class="bg-white p-2 rounded-xl">
            <img src="{{ asset('img/yape_qr.png') }}" alt="QR Yape" class="rounded-lg shadow-sm w-48 h-48 object-contain">
        </div>
        <p class="text-text-muted text-sm mt-2 text-center">Verifica la notificación de pago antes de confirmar.</p>
    </div>

    <div x-show="metodo === 'transferencia'" class="mb-6 card p-4 border-l-4 border-l-brand" style="display: none;" x-transition>
        <h4 class="font-bold mb-4 text-brand text-lg">Datos Bancarios</h4>
        <div class="space-y-3 text-sm">
            <div class="flex justify-between border-b border-surface-3 pb-2"><span class="text-text-muted">Banco:</span> <span class="font-bold text-lg">BCP</span></div>
            <div class="flex justify-between border-b border-surface-3 pb-2"><span class="text-text-muted">Cuenta Soles:</span> <span class="font-bold font-mono text-base tracking-wider">191-12345678-0-12</span></div>
            <div class="flex justify-between border-b border-surface-3 pb-2"><span class="text-text-muted">CCI:</span> <span class="font-bold font-mono">0021911234567801234</span></div>
            <div class="flex justify-between"><span class="text-text-muted">Titular:</span> <span class="font-bold text-white">Stación 79 SAC</span></div>
        </div>
    </div>

    <div x-show="metodo === 'efectivo'" class="mb-6 card p-6 border-l-4 border-l-success" style="display: none;" x-transition>
        <div class="text-center mb-4">
            <div class="text-5xl mb-3">💵</div>
            <h4 class="font-bold text-xl mb-1 text-success">Pago en Efectivo</h4>
            <p class="text-sm text-text-muted">Ingresa el monto recibido para calcular el vuelto.</p>
        </div>
        
        <div class="mb-4">
            <label class="form-label text-center block">Monto Recibido (S/)</label>
            <input type="number" form="pagoForm" name="monto_recibido" x-model="montoRecibido" step="0.10" min="{{ $pedido->total }}" class="form-input text-center text-2xl font-bold" placeholder="Ej: 50.00">
        </div>
        
        <div class="bg-surface-3 p-4 rounded-xl text-center border border-outline">
            <div class="text-sm font-bold text-text-muted uppercase mb-1">Vuelto a entregar</div>
            <div class="text-3xl font-black" :class="vuelto > 0 ? 'text-success' : 'text-text-muted'" x-text="vuelto > 0 ? 'S/ ' + vuelto.toFixed(2) : 'S/ 0.00'"></div>
        </div>
    </div>

    <button type="submit" form="pagoForm" class="btn btn-success btn-full btn-lg font-extrabold text-base mb-8 shadow-lg shadow-green-900/50" :disabled="metodo === 'efectivo' && (!montoRecibido || montoRecibido < {{ $pedido->total }})">
        CONFIRMAR PAGO
    </button>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('pagoForm', () => ({
        metodo: 'qr',
        total: {{ $pedido->total }},
        montoRecibido: '',
        get vuelto() {
            const recibido = parseFloat(this.montoRecibido);
            if (isNaN(recibido) || recibido < this.total) return 0;
            return recibido - this.total;
        }
    }));
});
</script>
@endsection
