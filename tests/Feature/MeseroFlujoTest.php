<?php

use App\Models\User;
use App\Models\Mesa;
use App\Models\Producto;
use App\Models\Pedido;
use function Pest\Laravel\{actingAs, get, post};

beforeEach(function () {
    $this->mesero = User::factory()->create(['role' => 'mesero']);
});

test('el mesero puede ver la lista de mesas', function () {
    actingAs($this->mesero)
        ->get('/mesero')
        ->assertStatus(200)
        ->assertSee('Mesas');
});

test('el mesero puede abrir una mesa disponible y ver el formulario de pedido', function () {
    $mesa = Mesa::factory()->create(['estado' => 'disponible']);

    actingAs($this->mesero)
        ->get('/mesero/mesas/' . $mesa->id)
        ->assertStatus(200)
        ->assertSee('Mesa disponible');
        
    actingAs($this->mesero)
        ->get('/mesero/pedidos/create?mesa_id=' . $mesa->id)
        ->assertStatus(200);
});

test('el mesero puede registrar el cobro de un pedido y la mesa se libera', function () {
    $mesa = Mesa::factory()->create(['estado' => 'ocupada']);
    
    $pedido = Pedido::factory()->create([
        'mesa_id' => $mesa->id,
        'user_id' => $this->mesero->id,
        'estado' => 'listo',
        'total' => 50.00
    ]);

    actingAs($this->mesero)
        ->post('/mesero/pagos/' . $pedido->id, [
            'metodo_pago' => 'efectivo',
            'monto_recibido' => 100.00
        ])
        ->assertRedirect('/mesero/pedidos/' . $pedido->id)
        ->assertSessionHas('success');

    $this->assertDatabaseHas('pagos', [
        'pedido_id' => $pedido->id,
        'metodo_pago' => 'efectivo',
        'monto' => 50.00,
        'monto_recibido' => 100.00,
        'confirmado' => 1
    ]);

    $this->assertDatabaseHas('pedidos', [
        'id' => $pedido->id,
        'estado' => 'atendido'
    ]);

    $this->assertDatabaseHas('mesas', [
        'id' => $mesa->id,
        'estado' => 'disponible'
    ]);
});
