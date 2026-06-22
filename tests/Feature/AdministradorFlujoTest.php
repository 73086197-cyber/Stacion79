<?php

use App\Models\User;
use App\Models\Mesa;
use App\Models\Pedido;
use function Pest\Laravel\{actingAs, get, post, delete};

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
});

test('el administrador puede ver el panel estadístico', function () {
    actingAs($this->admin)
        ->get('/admin')
        ->assertStatus(200)
        ->assertSee('Dashboard');
});

test('el administrador puede crear una mesa disponible', function () {
    actingAs($this->admin)
        ->post('/admin/mesas', [
            'numero' => '99',
            'estado' => 'disponible',
        ])
        ->assertRedirect('/admin/mesas')
        ->assertSessionHas('success');

    $this->assertDatabaseHas('mesas', [
        'numero' => '99',
        'estado' => 'disponible',
    ]);
});

test('el administrador no puede eliminar mesas que tengan pedidos activos', function () {
    $mesa = Mesa::factory()->create(['estado' => 'ocupada']);
    
    // Crear un pedido activo (en_preparacion) para esta mesa
    Pedido::factory()->create([
        'mesa_id' => $mesa->id,
        'estado' => 'en_preparacion',
        'user_id' => $this->admin->id, // Mesero ficticio para la prueba
    ]);

    actingAs($this->admin)
        ->delete('/admin/mesas/' . $mesa->id)
        ->assertRedirect()
        ->assertSessionHas('error');

    $this->assertDatabaseHas('mesas', [
        'id' => $mesa->id,
    ]);
});

test('un usuario con rol de mesero no puede acceder a las rutas de administrador', function () {
    $mesero = User::factory()->create(['role' => 'mesero']);

    actingAs($mesero)
        ->get('/admin')
        ->assertStatus(403);
});
