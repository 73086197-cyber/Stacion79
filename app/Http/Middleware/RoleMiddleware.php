<?php

namespace App\Http\Middleware;

use Closure;

class RoleMiddleware
{
    /**
     * Verifica que el usuario autenticado tenga el rol requerido.
     * Acepta múltiples roles separados por coma: role:admin,mesero
     */
    public function handle($request, Closure $next, $role)
    {
        // Si no está autenticado (por ejemplo, si acaba de presionar salir), al login directo
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        // Si está autenticado pero su rol no coincide
        if (auth()->user()->role !== $role) {
            abort(403, 'No tienes autorización para acceder a esta sección.');
        }

        return $next($request);
    }
}
