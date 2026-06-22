<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// ─── Raíz: redirige al login ───────────────────────────────────────────────
Route::get('/', function () {
    return redirect()->route('login');
});

// ─── Auth (login / logout — el registro es solo interno vía admin) ─────────
require __DIR__.'/auth.php';

// ═══════════════════════════════════════════════════════════════════════════
// MÓDULO ADMINISTRADOR
// ═══════════════════════════════════════════════════════════════════════════
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    // Dashboard
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])
        ->name('dashboard');

    // Mesas
    Route::resource('mesas', \App\Http\Controllers\Admin\MesaController::class);

    // Reservas
    Route::resource('reservas', \App\Http\Controllers\Admin\ReservaController::class);
    Route::patch('reservas/{reserva}/asistio', [\App\Http\Controllers\Admin\ReservaController::class, 'asistio'])->name('reservas.asistio');

    // Categorías
    Route::resource('categorias', \App\Http\Controllers\Admin\CategoriaController::class);

    // Productos
    Route::resource('productos', \App\Http\Controllers\Admin\ProductoController::class);

    // Usuarios
    Route::resource('usuarios', \App\Http\Controllers\Admin\UsuarioController::class);

    // Pedidos (supervisión)
    Route::get('pedidos', [\App\Http\Controllers\Admin\PedidoController::class, 'index'])
        ->name('pedidos.index');
    Route::patch('pedidos/{pedido}/cancelar', [\App\Http\Controllers\Admin\PedidoController::class, 'cancelar'])
        ->name('pedidos.cancelar');

    // Boleta PDF (accesible también desde admin)
    Route::get('boleta/{pedido}', [\App\Http\Controllers\PdfController::class, 'boleta'])
        ->name('boleta.pdf');

    // Tiquetera Térmica POS
    Route::get('pos/{pedido}', [\App\Http\Controllers\PdfController::class, 'pos'])
        ->name('pos.print');
});

// ═══════════════════════════════════════════════════════════════════════════
// MÓDULO MESERO
// ═══════════════════════════════════════════════════════════════════════════
Route::middleware(['auth', 'role:mesero'])
    ->prefix('mesero')
    ->name('mesero.')
    ->group(function () {

    // Dashboard / Mesas
    Route::get('/', [\App\Http\Controllers\Mesero\DashboardController::class, 'index'])
        ->name('dashboard');

    // Mesas (vista detallada por mesa — corrige el error 404)
    Route::get('/mesas/{mesa}',               [\App\Http\Controllers\Mesero\MesaController::class, 'show'])          ->name('mesas.show');
    Route::post('/mesas/{mesa}/verificar-dni', [\App\Http\Controllers\Mesero\MesaController::class, 'verificarDni']) ->name('mesas.verificar-dni');

    // Pedidos
    Route::get('/pedidos',                    [\App\Http\Controllers\Mesero\PedidoController::class, 'index'])   ->name('pedidos.index');
    Route::get('/pedidos/create',             [\App\Http\Controllers\Mesero\PedidoController::class, 'create'])  ->name('pedidos.create');
    Route::post('/pedidos',                   [\App\Http\Controllers\Mesero\PedidoController::class, 'store'])   ->name('pedidos.store');
    Route::get('/pedidos/{pedido}',           [\App\Http\Controllers\Mesero\PedidoController::class, 'show'])    ->name('pedidos.show');
    Route::get('/pedidos/{pedido}/edit',      [\App\Http\Controllers\Mesero\PedidoController::class, 'edit'])    ->name('pedidos.edit');
    Route::put('/pedidos/{pedido}',           [\App\Http\Controllers\Mesero\PedidoController::class, 'update'])  ->name('pedidos.update');
    Route::patch('/pedidos/{pedido}/cancelar',[\App\Http\Controllers\Mesero\PedidoController::class, 'cancelar'])->name('pedidos.cancelar');
    Route::patch('/pedidos/{pedido}/asignar', [\App\Http\Controllers\Mesero\PedidoController::class, 'asignar']) ->name('pedidos.asignar');

    // Polling de Reactividad
    Route::get('/polling/dashboard',          [\App\Http\Controllers\Mesero\PollingController::class, 'getEstadosDash'])   ->name('polling.dashboard');
    Route::get('/polling/pedido/{pedido}',    [\App\Http\Controllers\Mesero\PollingController::class, 'getEstadoPedido']) ->name('polling.pedido');

    // Pagos
    Route::get('/pagos/{pedido}',  [\App\Http\Controllers\Mesero\PagoController::class, 'create'])->name('pagos.create');
    Route::post('/pagos/{pedido}', [\App\Http\Controllers\Mesero\PagoController::class, 'store']) ->name('pagos.store');

    // Boleta PDF
    Route::get('/boleta/{pedido}', [\App\Http\Controllers\PdfController::class, 'boleta'])->name('boleta.pdf');

    // Tiquetera Térmica POS
    Route::get('/pos/{pedido}',    [\App\Http\Controllers\PdfController::class, 'pos'])   ->name('pos.print');
});

// ═══════════════════════════════════════════════════════════════════════════
// MÓDULO COCINA
// ═══════════════════════════════════════════════════════════════════════════
Route::middleware(['auth', 'role:cocina'])
    ->prefix('cocina')
    ->name('cocina.')
    ->group(function () {

    // Dashboard / Comandas
    Route::get('/', [\App\Http\Controllers\Cocina\CocinaController::class, 'index'])
        ->name('dashboard');

    // Polling JSON
    Route::get('/get-pedidos', [\App\Http\Controllers\Cocina\CocinaController::class, 'getPedidos'])
        ->name('pedidos.json');

    // Cambiar estado de pedido
    Route::patch('/pedidos/{pedido}/estado', [\App\Http\Controllers\Cocina\CocinaController::class, 'cambiarEstado'])
        ->name('pedidos.estado');
});

// ─── Profile (accesible a cualquier usuario autenticado) ──────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile',    [\App\Http\Controllers\ProfileController::class, 'edit'])   ->name('profile.edit');
    Route::patch('/profile',  [\App\Http\Controllers\ProfileController::class, 'update']) ->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});
