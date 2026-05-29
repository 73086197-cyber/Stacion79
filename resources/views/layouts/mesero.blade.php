<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1e293b">
    <title>Mesero · Stación 79</title>
    {{-- Assets compilados localmente por Vite — funciona sin internet --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* ── Design tokens ────────────────────────────────────────────────── */
        /* Variables CSS manejadas ahora globalmente en app.css a través de Tailwind */

        /* ── Base reset táctil ────────────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; }
        html, body   { height: 100%; margin: 0; font-family: 'Figtree', system-ui, sans-serif; }
        body         { background: var(--surface); color: var(--text); overflow-x: hidden; }
        button, a    { -webkit-tap-highlight-color: transparent; cursor: pointer; }

        /* ── Top nav ──────────────────────────────────────────────────────── */
        .top-nav {
            position: sticky; top: 0; z-index: 50;
            background: var(--surface-2);
            border-bottom: 1px solid var(--surface-3);
            display: flex; align-items: center; justify-content: space-between;
            padding: .75rem 1rem;
            box-shadow: var(--shadow);
        }
        .top-nav .brand   { font-size: 1.1rem; font-weight: 800; color: var(--brand); letter-spacing: -.5px; }
        .top-nav .nav-btn { background: var(--surface-3); border: none; color: var(--text); padding: .5rem .9rem; border-radius: .6rem; font-size: .85rem; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: .35rem; }

        /* ── Bottom tab bar (mobile) ──────────────────────────────────────── */
        .tab-bar {
            position: fixed; bottom: 0; left: 0; right: 0; z-index: 50;
            background: rgba(10, 10, 10, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-top: 1px solid rgba(139, 0, 26, 0.3);
            display: grid; grid-template-columns: repeat(3, 1fr);
            padding: .4rem .5rem calc(.4rem + env(safe-area-inset-bottom));
        }
        .tab-btn {
            display: flex; flex-direction: column; align-items: center; gap: .15rem;
            background: none; border: none; color: var(--text-muted); font-size: .65rem; font-weight: 600;
            padding: .4rem .2rem; border-radius: .5rem; text-decoration: none; transition: color .15s;
        }
        .tab-btn svg { width: 1.4rem; height: 1.4rem; }
        .tab-btn.active, .tab-btn:hover { color: var(--brand); }
        .tab-btn.active svg { filter: drop-shadow(0 0 4px var(--brand)); }

        /* ── Scroll content (padded for tab bar) ─────────────────────────── */
        .page-content { padding: 1rem 1rem calc(5rem + env(safe-area-inset-bottom)); }

        /* ── Cards ────────────────────────────────────────────────────────── */
        .card {
            background: rgba(10, 10, 10, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(139, 0, 26, 0.3);
            box-shadow: 0 0 40px rgba(139, 0, 26, 0.1);
            border-radius: 1rem;
            overflow: hidden;
        }

        /* ── Mesa grid card ───────────────────────────────────────────────── */
        .mesa-card {
            background: var(--surface-2); border-radius: var(--radius);
            border: 2px solid var(--surface-3);
            padding: 1rem; display: flex; flex-direction: column;
            align-items: center; gap: .4rem; cursor: pointer;
            transition: transform .12s, border-color .15s, box-shadow .15s;
            user-select: none; -webkit-user-select: none;
            min-height: 5.5rem; position: relative;
        }
        .mesa-card:active         { transform: scale(.95); }
        .mesa-card.disponible     { border-color: var(--success); }
        .mesa-card.ocupada        { border-color: var(--danger);  }
        .mesa-card.reservada      { border-color: var(--warning); }
        .mesa-card .mesa-num      { font-size: 1.5rem; font-weight: 800; }
        .mesa-card .mesa-estado   { font-size: .65rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; }
        .mesa-card.disponible .mesa-estado { color: var(--success); }
        .mesa-card.ocupada    .mesa-estado { color: var(--danger);  }
        .mesa-card.reservada  .mesa-estado { color: var(--warning); }
        .mesa-card .mesa-dot {
            width: .55rem; height: .55rem; border-radius: 50%; position: absolute; top: .6rem; right: .6rem;
        }
        .disponible .mesa-dot { background: var(--success); box-shadow: 0 0 6px var(--success); }
        .ocupada    .mesa-dot { background: var(--danger);  box-shadow: 0 0 6px var(--danger);  animation: pulse 1.5s infinite; }
        .reservada  .mesa-dot { background: var(--warning); box-shadow: 0 0 6px var(--warning); }

        @keyframes pulse { 0%,100%{ opacity:1 } 50%{ opacity:.4 } }

        /* ── Badge ────────────────────────────────────────────────────────── */
        .badge { display: inline-flex; align-items: center; padding: .2rem .6rem; border-radius: 2rem; font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; }
        .badge-success  { background: rgba(34,197,94,.15);  color: var(--success); }
        .badge-danger   { background: rgba(239,68,68,.15);  color: var(--danger);  }
        .badge-warning  { background: rgba(245,158,11,.15); color: var(--warning); }
        .badge-info     { background: rgba(56,189,248,.15); color: var(--info);    }
        .badge-muted    { background: var(--surface-3);     color: var(--text-muted); }

        /* ── Buttons ──────────────────────────────────────────────────────── */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: .45rem;
            padding: .75rem 1.25rem; border-radius: .75rem; border: none;
            font-size: .9rem; font-weight: 700; text-decoration: none; transition: all .15s;
            user-select: none; -webkit-user-select: none;
        }
        .btn:active { transform: scale(.97); }
        .btn-primary  { background: var(--brand);      color: #fff; }
        .btn-primary:hover  { background: var(--brand-dark); }
        .btn-success  { background: var(--success);    color: #fff; }
        .btn-danger   { background: var(--danger);     color: #fff; }
        .btn-ghost    { background: var(--surface-3);  color: var(--text); }
        .btn-ghost:hover { background: #475569; }
        .btn-full     { width: 100%; }
        .btn-lg       { padding: 1rem 1.5rem; font-size: 1rem; border-radius: 1rem; min-height: 3.5rem; }

        /* ── Form controls ────────────────────────────────────────────────── */
        .form-label { display: block; font-size: .8rem; font-weight: 600; color: var(--text-muted); margin-bottom: .35rem; text-transform: uppercase; letter-spacing: .04em; }
        .form-input {
            width: 100%; background: var(--surface-3); border: 1.5px solid #475569;
            color: var(--text); border-radius: .65rem; padding: .75rem 1rem;
            font-size: 1rem; outline: none; transition: border-color .15s;
        }
        .form-input:focus { border-color: var(--brand); }
        .form-select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right .75rem center; background-size: 1.1rem; padding-right: 2.5rem; }

        /* ── Product card (pedido) ────────────────────────────────────────── */
        .product-card {
            background: var(--surface-3); border-radius: .75rem;
            padding: .75rem; display: flex; align-items: center; gap: .75rem;
            border: 1.5px solid transparent; transition: border-color .15s;
        }
        .product-card.selected { border-color: var(--brand); }
        .product-card .prod-img { width: 3rem; height: 3rem; border-radius: .5rem; object-fit: cover; background: var(--surface-2); flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
        .product-card .prod-info { flex: 1; min-width: 0; }
        .product-card .prod-name { font-weight: 700; font-size: .9rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .product-card .prod-price{ font-size: .85rem; color: var(--brand); font-weight: 800; }
        .qty-control { display: flex; align-items: center; gap: .4rem; }
        .qty-btn { width: 2.2rem; height: 2.2rem; border-radius: .5rem; border: none; font-size: 1.1rem; font-weight: 800; display: flex; align-items: center; justify-content: center; }
        .qty-btn.minus { background: var(--surface-2); color: var(--text); }
        .qty-btn.plus  { background: var(--brand);     color: #fff; }
        .qty-display   { width: 2rem; text-align: center; font-weight: 800; font-size: 1rem; }

        /* ── Floating cart button ─────────────────────────────────────────── */
        .float-cart {
            position: fixed; bottom: calc(4.5rem + env(safe-area-inset-bottom)); right: 1rem;
            background: var(--brand); color: #fff; border: none; border-radius: 50%;
            width: 3.5rem; height: 3.5rem; display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 20px rgba(249,115,22,.5); font-size: 1.4rem;
            z-index: 40; transition: transform .15s;
        }
        .float-cart:active { transform: scale(.93); }
        .float-cart .cart-count {
            position: absolute; top: -.3rem; right: -.3rem;
            background: var(--danger); color: #fff; border-radius: 50%;
            width: 1.3rem; height: 1.3rem; font-size: .7rem; font-weight: 800;
            display: flex; align-items: center; justify-content: center;
        }

        /* ── Modals (payment, cart detail) ───────────────────────────────── */
        .modal-overlay {
            position: fixed; inset: 0; z-index: 60;
            background: rgba(0,0,0,.7); backdrop-filter: blur(4px);
            display: flex; align-items: flex-end;
        }
        .modal-sheet {
            background: rgba(10, 10, 10, 0.95); width: 100%; max-height: 92vh;
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border-top: 1px solid rgba(139, 0, 26, 0.3);
            box-shadow: 0 -10px 40px rgba(139, 0, 26, 0.1);
            border-radius: 1.25rem 1.25rem 0 0;
            overflow-y: auto; padding: 1.25rem 1rem calc(1.25rem + env(safe-area-inset-bottom));
            animation: slideUp .25s ease;
        }
        @keyframes slideUp { from { transform: translateY(100%); } to { transform: translateY(0); } }
        .modal-handle { width: 2.5rem; height: .3rem; background: var(--brand); border-radius: 1rem; margin: 0 auto 1.2rem; }

        /* ── Payment method cards ─────────────────────────────────────────── */
        .pay-method {
            background: var(--surface-3); border: 2px solid var(--surface-3);
            border-radius: var(--radius); padding: 1rem; cursor: pointer;
            transition: border-color .15s, background .15s; display: flex; align-items: center; gap: 1rem;
        }
        .pay-method:has(input:checked) { border-color: var(--brand); background: rgba(249,115,22,.08); }
        .pay-method input[type=radio]  { display: none; }
        .pay-method .pay-icon          { font-size: 2rem; width: 3rem; text-align: center; }
        .pay-method .pay-label         { font-weight: 700; font-size: 1rem; }
        .pay-method .pay-desc          { font-size: .8rem; color: var(--text-muted); margin-top: .1rem; }

        /* ── QR container ─────────────────────────────────────────────────── */
        .qr-box { background: #fff; border-radius: 1rem; padding: 1rem; display: flex; flex-direction: column; align-items: center; gap: .5rem; }
        .qr-box img { width: min(16rem, 100%); }

        /* ── Alert messages ───────────────────────────────────────────────── */
        .alert { border-radius: .75rem; padding: .85rem 1rem; font-size: .9rem; font-weight: 600; display: flex; align-items: center; gap: .6rem; margin-bottom: 1rem; }
        .alert-success { background: rgba(34,197,94,.12);  border: 1px solid rgba(34,197,94,.3);  color: var(--success); }
        .alert-danger  { background: rgba(239,68,68,.12);  border: 1px solid rgba(239,68,68,.3);  color: var(--danger);  }

        /* ── Dividers & sections ──────────────────────────────────────────── */
        .section-title { font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: var(--text-muted); margin-bottom: .75rem; }
        .divider       { height: 1px; background: var(--surface-3); margin: 1rem 0; }

        /* ── Scrollable category pills ────────────────────────────────────── */
        .cat-pills { display: flex; gap: .5rem; overflow-x: auto; padding-bottom: .5rem; scrollbar-width: none; }
        .cat-pills::-webkit-scrollbar { display: none; }
        .cat-pill { flex-shrink: 0; padding: .45rem 1rem; border-radius: 2rem; background: var(--surface-3); color: var(--text-muted); font-size: .82rem; font-weight: 700; border: 1.5px solid transparent; transition: all .15s; cursor: pointer; white-space: nowrap; }
        .cat-pill.active { background: rgba(249,115,22,.15); border-color: var(--brand); color: var(--brand); }

        /* ── Order list row ───────────────────────────────────────────────── */
        .order-row { display: flex; align-items: center; gap: .75rem; padding: .85rem 0; border-bottom: 1px solid var(--surface-3); }
        .order-row:last-child { border-bottom: none; }
        .order-row .or-num  { width: 2.5rem; height: 2.5rem; border-radius: .6rem; background: var(--surface-3); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: .9rem; color: var(--brand); flex-shrink: 0; }
        .order-row .or-info { flex: 1; }
        .order-row .or-title{ font-weight: 700; font-size: .95rem; }
        .order-row .or-meta { font-size: .8rem; color: var(--text-muted); margin-top: .1rem; }
        .order-row .or-total{ font-weight: 800; font-size: 1rem; color: var(--brand); }

        /* ── Skeleton / empty state ───────────────────────────────────────── */
        .empty-state { display: flex; flex-direction: column; align-items: center; gap: 1rem; padding: 3rem 1rem; text-align: center; }
        .empty-state .es-icon { font-size: 3.5rem; opacity: .3; }
        .empty-state .es-text { color: var(--text-muted); font-size: .95rem; }

        /* ── Desktop overrides (≥ 768px) ──────────────────────────────────── */
        @media (min-width: 768px) {
            .tab-bar   { display: none; }
            .page-content { padding: 1.5rem 2rem; max-width: 1200px; margin: 0 auto; }
            .desktop-sidebar {
                display: flex; gap: 1.5rem;
            }
            .desktop-sidebar .sidebar { width: 260px; flex-shrink: 0; }
            .desktop-sidebar .main    { flex: 1; min-width: 0; }
            .float-cart { bottom: 1.5rem; }
        }
    </style>
</head>
<body x-data="{}">

    {{-- ── Top navigation bar ─────────────────────────────────────────── --}}
    <nav class="top-nav">
        <div class="flex items-center gap-3">
            <span class="brand">🍽 Stación 79</span>
            <span style="background:rgba(249,115,22,.15);color:var(--brand);font-size:.7rem;font-weight:700;padding:.2rem .6rem;border-radius:2rem;">MESERO</span>
        </div>
        <div class="flex items-center gap-2">
            <span style="font-size:.8rem;color:var(--text-muted);">{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-btn" title="Cerrar sesión">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:1rem;height:1rem">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
                    </svg>
                    <span class="hidden md:inline">Salir</span>
                </button>
            </form>
        </div>
    </nav>

    {{-- ── Flash messages ──────────────────────────────────────────────── --}}
    @if(session('success'))
        <div class="alert alert-success mx-4 mt-3">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:1.1rem;height:1.1rem;flex-shrink:0"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger mx-4 mt-3">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:1.1rem;height:1.1rem;flex-shrink:0"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- ── Main content slot ───────────────────────────────────────────── --}}
    <main class="page-content">
        @yield('content')
    </main>

    {{-- ── Bottom tab bar (móvil) ─────────────────────────────────────── --}}
    <nav class="tab-bar">
        <a href="{{ route('mesero.dashboard') }}"
           class="tab-btn {{ request()->routeIs('mesero.dashboard') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
            Mesas
        </a>
        <a href="{{ route('mesero.pedidos.create') }}"
           class="tab-btn {{ request()->routeIs('mesero.pedidos.create') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Nuevo
        </a>
        <a href="{{ route('mesero.pedidos.index') }}"
           class="tab-btn {{ request()->routeIs('mesero.pedidos.*') && !request()->routeIs('mesero.pedidos.create') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            Pedidos
        </a>
    </nav>

</body>
</html>
