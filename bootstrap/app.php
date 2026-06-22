<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Registrar el alias 'role' para el RoleMiddleware personalizado
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);

        // Redirigir dinámicamente a los usuarios autenticados que intenten visitar /login
        $middleware->redirectUsersTo(fn () => match(auth()->user()?->role) {
            'admin'  => route('admin.dashboard'),
            'mesero' => route('mesero.dashboard'),
            'cocina' => route('cocina.dashboard'),
            default  => '/',
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
