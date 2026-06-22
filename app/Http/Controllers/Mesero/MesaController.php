<?php

namespace App\Http\Controllers\Mesero;

use App\Http\Controllers\Controller;
use App\Models\Mesa;
use App\Models\Reserva;
use Illuminate\Http\Request;

class MesaController extends Controller
{
    /**
     * Muestra la vista detallada de una mesa.
     * Carga el pedido activo, la reserva activa y los detalles.
     */
    public function show(Mesa $mesa)
    {
        $mesa->load(['pedidoActivo.detalles.producto', 'reservaActiva']);

        return view('mesero.mesas.show', compact('mesa'));
    }

    /**
     * Verifica que el DNI coincida con la reserva activa de la mesa.
     * Devuelve JSON para Alpine.js.
     */
    public function verificarDni(Request $request, Mesa $mesa)
    {
        $request->validate(['dni' => 'required|string']);

        $mesa->load('reservaActiva');

        if (! $mesa->reservaActiva) {
            return response()->json([
                'valido'  => false,
                'mensaje' => 'Esta mesa no tiene una reserva activa para hoy.',
            ]);
        }

        $dniCorrecto = trim($mesa->reservaActiva->dni_cliente);
        $dniIngresado = trim($request->dni);

        if ($dniCorrecto !== $dniIngresado) {
            return response()->json([
                'valido'  => false,
                'mensaje' => 'El DNI no coincide con el cliente de la reserva. Verifica e inténtalo de nuevo.',
            ]);
        }

        return response()->json([
            'valido'  => true,
            'mensaje' => "DNI verificado. Bienvenido, {$mesa->reservaActiva->nombre_completo}.",
        ]);
    }
}
