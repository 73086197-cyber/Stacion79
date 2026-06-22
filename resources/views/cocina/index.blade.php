<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Panel de Cocina · Stación 79</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Variables ahora en app.css */
        body {
            background-color: var(--surface);
            color: var(--text);
            font-family: 'Figtree', sans-serif;
            margin: 0;
            height: 100vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .header {
            background: rgba(10, 10, 10, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(139, 0, 26, 0.3);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(139, 0, 26, 0.2);
            z-index: 10;
        }

        .time-display {
            font-size: 1.5rem;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
            color: var(--brand);
        }

        .board {
            flex: 1;
            padding: 1.5rem;
            overflow-y: auto;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
            align-content: start;
        }

        /* Custom Scrollbar for board */
        .board::-webkit-scrollbar {
            width: 12px;
        }

        .board::-webkit-scrollbar-track {
            background: var(--surface);
        }

        .board::-webkit-scrollbar-thumb {
            background-color: #334155;
            border-radius: 10px;
            border: 3px solid var(--surface);
        }

        .ticket {
            background: rgba(10, 10, 10, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(139, 0, 26, 0.3);
            border-top: 6px solid #8b001a;
            box-shadow: 0 10px 25px rgba(139, 0, 26, 0.2);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: transform 0.2s, border-color 0.3s;
            animation: popIn 0.3s ease-out;
        }

        @keyframes popIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Colores por estado */
        .ticket.pendiente {
            border-top-color: var(--danger);
        }

        .ticket.en_preparacion {
            border-top-color: var(--warning);
        }

        .ticket.listo {
            border-top-color: var(--success);
            opacity: .7;
        }

        /* Efecto pulse para pedidos retrasados (> 15 min) */
        .ticket.delayed {
            animation: pulse-border 2s infinite;
        }

        @keyframes pulse-border {
            0% {
                box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4);
            }

            70% {
                box-shadow: 0 0 0 15px rgba(239, 68, 68, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(239, 68, 68, 0);
            }
        }

        .ticket-header {
            padding: 1rem;
            background-color: rgba(0, 0, 0, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .mesa-badge {
            background: var(--brand);
            color: #fff;
            font-size: 1.5rem;
            font-weight: 900;
            padding: 0.2rem 0.8rem;
            border-radius: 0.5rem;
        }

        .timer {
            font-weight: 800;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .timer.high {
            color: var(--danger);
        }

        .timer.medium {
            color: var(--warning);
        }

        .ticket-body {
            padding: 1rem;
            flex: 1;
            font-size: 1.1rem;
        }

        .item-row {
            display: flex;
            gap: 0.75rem;
            padding: 0.5rem 0;
            border-bottom: 1px dashed #334155;
        }

        .item-row:last-child {
            border-bottom: none;
        }

        .qty {
            font-weight: 900;
            color: var(--brand);
            min-width: 1.8rem;
        }

        .prod-name {
            font-weight: 700;
        }

        .notas {
            background: rgba(239, 68, 68, 0.1);
            color: #fca5a5;
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-top: 1rem;
            font-size: 0.95rem;
            font-weight: 600;
            border-left: 3px solid var(--danger);
        }

        .ticket-footer {
            padding: 1rem;
            background: rgba(0, 0, 0, 0.2);
        }

        .btn-action {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
            font-size: 1.2rem;
            font-weight: 800;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: transform 0.1s, filter 0.2s;
        }

        .btn-action:active {
            transform: scale(0.97);
        }

        .btn-prepare {
            background-color: var(--warning);
            color: #000;
        }

        .btn-prepare:hover {
            filter: brightness(1.1);
        }

        .btn-ready {
            background-color: var(--success);
            color: #fff;
        }

        .btn-ready:hover {
            filter: brightness(1.1);
        }

        .empty-state {
            grid-column: 1 / -1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 60vh;
            color: var(--text-muted);
            opacity: 0.5;
        }

        .empty-state svg {
            width: 6rem;
            height: 6rem;
            margin-bottom: 1rem;
        }
    </style>
</head>

<body x-data="cocinaBoard()">

    <header class="header">
        <div class="flex items-center gap-4">
            <h1 class="text-2xl font-black tracking-tight text-white">👨‍🍳 PANEL DE COCINA</h1>
            <span class="bg-surface px-3 py-1 rounded-full text-sm font-bold text-brand border border-slate-700">EN
                VIVO</span>
        </div>
        <div class="flex items-center gap-6">
            <div class="text-slate-400 font-medium">Comandas activas: <span class="text-white font-bold text-lg"
                    x-text="pedidos.length"></span></div>
            <div class="time-display" x-text="currentTime">--:--:--</div>

            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit"
                    class="text-sm text-slate-400 hover:text-red-500 underline bg-transparent border-none cursor-pointer">
                    Salir
                </button>
            </form>

        </div>
    </header>

    <main class="board">
        <!-- Skeleton Loader inicial -->
        <template x-if="loading && pedidos.length === 0">
            <div class="empty-state">
                <div class="animate-spin rounded-full h-16 w-16 border-b-4 border-brand mb-4"></div>
                <h2 class="text-2xl font-bold">Conectando con el salón...</h2>
            </div>
        </template>

        <!-- Empty State -->
        <template x-if="!loading && pedidos.length === 0">
            <div class="empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h2 class="text-3xl font-bold">¡Todo limpio! No hay comandas.</h2>
                <p class="text-lg mt-2">Esperando nuevos pedidos...</p>
            </div>
        </template>

        <!-- Tarjetas de Pedidos -->
        <template x-for="pedido in pedidos" :key="pedido.id">
            <div class="ticket"
                :class="{
                    'pendiente': pedido.estado === 'pendiente',
                    'en_preparacion': pedido.estado === 'en_preparacion',
                    'delayed': pedido.minutos_transcurridos >= 15
                }">

                <div class="ticket-header">
                    <div class="mesa-badge" x-text="'M' + pedido.mesa_numero"></div>
                    <div class="text-right">
                        <div class="timer"
                            :class="{
                                'high': pedido.minutos_transcurridos >= 15,
                                'medium': pedido.minutos_transcurridos >= 10 && pedido.minutos_transcurridos < 15
                            }">
                            ⏱️ <span x-text="pedido.minutos_transcurridos + ' min'"></span>
                        </div>
                        <div class="text-xs text-slate-400 font-bold uppercase mt-1"
                            x-text="'Ped: ' + pedido.created_at_human"></div>
                    </div>
                </div>

                <div class="ticket-body">
                    <div class="text-sm font-bold text-slate-400 mb-3 border-b border-slate-700 pb-2">
                        Mesero: <span class="text-white" x-text="pedido.mesero_nombre"></span>
                    </div>

                    <template x-for="item in pedido.detalles">
                        <div class="item-row">
                            <span class="qty" x-text="item.cantidad + 'x'"></span>
                            <span class="prod-name" x-text="item.producto_nombre"></span>
                        </div>
                    </template>

                    <template x-if="pedido.notas">
                        <div class="notas">
                            ⚠️ <span x-text="pedido.notas"></span>
                        </div>
                    </template>
                </div>

                <div class="ticket-footer">
                    <template x-if="pedido.estado === 'pendiente'">
                        <button type="button" class="btn-action btn-prepare shadow-lg shadow-yellow-900/50"
                            @click="cambiarEstado(pedido.id, 'en_preparacion')">
                            ▶️ Preparar
                        </button>
                    </template>
                    <template x-if="pedido.estado === 'en_preparacion'">
                        <button type="button" class="btn-action btn-ready shadow-lg shadow-green-900/50"
                            @click="cambiarEstado(pedido.id, 'listo')">
                            ✅ ¡Listo!
                        </button>
                    </template>
                    <template x-if="pedido.estado === 'listo'">
                        <div style="background:rgba(34,197,94,.15);border:1px solid var(--success);color:var(--success);text-align:center;padding:.75rem;border-radius:.5rem;font-weight:800;font-size:1rem;">
                            ✅ ENTREGADO AL MESERO — Esperando cobro
                        </div>
                    </template>
                </div>

            </div>
        </template>
    </main>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('cocinaBoard', () => ({
                pedidos: [],
                loading: true,
                currentTime: '',
                pollInterval: null,
                clockInterval: null,

                init() {
                    this.updateClock();
                    this.clockInterval = setInterval(() => this.updateClock(), 1000);

                    this.fetchPedidos();
                    // Refresca cada 5 segundos
                    this.pollInterval = setInterval(() => this.fetchPedidos(), 5000);
                },

                updateClock() {
                    const now = new Date();
                    this.currentTime = now.toLocaleTimeString('es-PE', {
                        hour12: false
                    });
                },

                async fetchPedidos() {
                    try {
                        const res = await fetch('{{ route('cocina.pedidos.json') }}', {
                            headers: {
                                'Accept': 'application/json'
                            }
                        });
                        const data = await res.json();
                        // Actualizamos el array. Alpine re-renderiza eficientemente por el :key
                        this.pedidos = data;
                    } catch (e) {
                        console.error('Error al hacer polling:', e);
                    } finally {
                        this.loading = false;
                    }
                },

                async cambiarEstado(id, nuevoEstado) {
                    // Actualización optimista — solo cambia el estado en pantalla, nunca elimina la tarjeta
                    const index = this.pedidos.findIndex(p => p.id === id);
                    if (index > -1) {
                        this.pedidos[index].estado = nuevoEstado;
                    }

                    // Enviar a DB
                    try {
                        await fetch(`/cocina/pedidos/${id}/estado`, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                estado: nuevoEstado
                            })
                        });

                        // Forzamos un fetch para asegurar consistencia con la DB
                        this.fetchPedidos();

                    } catch (e) {
                        alert('Hubo un error de conexión al cambiar el estado. Verifica la red.');
                        this.fetchPedidos(); // Revertir si hay error
                    }
                }
            }))
        });
    </script>
</body>

</html>
