<?php

use App\Models\User;
use function Pest\Laravel\{get, post, actingAs, assertAuthenticatedAs, assertGuest};

test('un usuario puede ver la pantalla de login', function () {
    $response = get('/login');
    $response->assertStatus(200);
});

test('los administradores son redirigidos a su panel tras login', function () {
    $user = User::factory()->create([
        'role' => 'admin',
        'password' => bcrypt('password123'),
    ]);

    $response = post('/login', [
        'email' => $user->email,
        'password' => 'password123',
    ]);

    assertAuthenticatedAs($user);
    $response->assertRedirect('/admin');
});

test('los meseros son redirigidos a su panel tras login', function () {
    $user = User::factory()->create([
        'role' => 'mesero',
        'password' => bcrypt('password123'),
    ]);

    $response = post('/login', [
        'email' => $user->email,
        'password' => 'password123',
    ]);

    assertAuthenticatedAs($user);
    $response->assertRedirect('/mesero');
});

test('los usuarios de cocina son redirigidos a su panel tras login', function () {
    $user = User::factory()->create([
        'role' => 'cocina',
        'password' => bcrypt('password123'),
    ]);

    $response = post('/login', [
        'email' => $user->email,
        'password' => 'password123',
    ]);

    assertAuthenticatedAs($user);
    $response->assertRedirect('/cocina');
});

test('los usuarios no autenticados no pueden ver el dashboard y son redirigidos al login', function () {
    $responseAdmin = get('/admin');
    $responseAdmin->assertRedirect('/login');

    $responseMesero = get('/mesero');
    $responseMesero->assertRedirect('/login');
});
