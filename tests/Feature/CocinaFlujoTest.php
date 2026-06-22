<?php

use App\Models\User;
use App\Models\Mesa;
use App\Models\Pedido;
use function Pest\Laravel\{actingAs, get, patch};

beforeEach(function () {
    $this->cocina = User::factory()->create(['role' => 'cocina']);
    
    $this->mesa = Mesa::factory()->create(['estado' => 'ocupada']);
    $this->mesero = User::factory()->create(['role' => 'mesero']);
});

test('el cocinero puede ver el panel de comandas', function () {
    actingAs($this->cocina)
        ->get('/cocina')
        ->assertStatus(200)
        ->assertSee('Vista de Cocina');
});

test('la api devuelve los pedidos pendientes y en preparacion', function () {
    Pedido::factory()->create([
        'mesa_id' => $this->mesa->id,
        'user_id' => $this->mesero->id,
        'estado' => 'pendiente',
    ]);

    actingAs($this->cocina)
        ->getJson('/cocina/get-pedidos')
        ->assertStatus(200)
        ->assertJsonCount(1);
});

test('el cocinero puede cambiar el estado de un pedido a en preparacion', function () {
    $pedido = Pedido::factory()->create([
        'mesa_id' => $this->mesa->id,
        'user_id' => $this->mesero->id,
        'estado' => 'pendiente',
    ]);

    actingAs($this->cocina)
        ->patch('/cocina/pedidos/' . $pedido->id . '/estado', [
            'estado' => 'en_preparacion'
        ])
        ->assertStatus(200)
        ->assertJson(['success' => true]);

    $this->assertDatabaseHas('pedidos', [
        'id' => $pedido->id,
        'estado' => 'en_preparacion',
    ]);
});

test('el cocinero puede marcar un pedido como listo', function () {
    $pedido = Pedido::factory()->create([
        'mesa_id' => $this->mesa->id,
        'user_id' => $this->mesero->id,
        'estado' => 'en_preparacion',
    ]);

    actingAs($this->cocina)
        ->patch('/cocina/pedidos/' . $pedido->id . '/estado', [
            'estado' => 'listo'
        ])
        ->assertStatus(200);

    $this->assertDatabaseHas('pedidos', [
        'id' => $pedido->id,
        'estado' => 'listo',
    ]);
});
