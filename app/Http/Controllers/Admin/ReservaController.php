<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mesa;
use App\Models\Reserva;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    /**
     * Muestra el historial completo de reservas y libera automáticamente
     * las que han superado el tiempo de tolerancia (30 min).
     */
    public function index(Request $request)
    {
        // Liberar mesas cuya reserva activa ha vencido
        $this->liberarReservasVencidas();

        $query = Reserva::with('mesa')
            ->orderByDesc('fecha')
            ->orderByDesc('hora_reserva');

        // Filtros opcionales
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        if ($request->filled('fecha')) {
            $query->whereDate('fecha', $request->fecha);
        }
        if ($request->filled('dni')) {
            $query->where('dni_cliente', 'like', '%' . $request->dni . '%');
        }

        $reservas = $query->paginate(20)->withQueryString();

        return view('admin.reservas.index', compact('reservas'));
    }

    /**
     * Formulario para registrar una nueva reserva.
     */
    public function create()
    {
        // Solo mesas disponibles o ya reservadas (se puede re-reservar para otro día)
        $mesas = Mesa::orderBy('numero')->get();

        return view('admin.reservas.create', compact('mesas'));
    }

    /**
     * Guarda la reserva y cambia el estado de la mesa a "reservada".
     */
    public function store(Request $request)
    {
        $request->validate([
            'mesa_id'          => 'required|exists:mesas,id',
            'dni_cliente'      => 'required|string|min:8|max:15',
            'nombre_cliente'   => 'required|string|max:100',
            'apellido_cliente' => 'required|string|max:100',
            'fecha'            => 'required|date|after_or_equal:today',
            'hora_reserva'     => 'required|date_format:H:i',
            'notas'            => 'nullable|string|max:500',
        ], [
            'fecha.after_or_equal'    => 'La fecha de la reserva no puede ser anterior a hoy.',
            'hora_reserva.date_format'=> 'El formato de hora debe ser HH:MM.',
        ]);

        // Verificar que no haya otra reserva activa para esa mesa en esa fecha
        $conflicto = Reserva::where('mesa_id', $request->mesa_id)
            ->whereDate('fecha', $request->fecha)
            ->where('estado', 'activa')
            ->exists();

        if ($conflicto) {
            return back()->withInput()
                ->with('error', 'Ya existe una reserva activa para esa mesa en esa fecha.');
        }

        $reserva = Reserva::create([
            'mesa_id'          => $request->mesa_id,
            'dni_cliente'      => $request->dni_cliente,
            'nombre_cliente'   => $request->nombre_cliente,
            'apellido_cliente' => $request->apellido_cliente,
            'fecha'            => $request->fecha,
            'hora_reserva'     => $request->hora_reserva,
            'estado'           => Reserva::ACTIVA,
            'notas'            => $request->notas,
        ]);

        // Si la reserva es para hoy, cambiar el estado de la mesa a "reservada"
        if ($reserva->fecha->isToday()) {
            Mesa::find($request->mesa_id)->update(['estado' => Mesa::RESERVADA]);
        }

        return redirect()->route('admin.reservas.index')
            ->with('success', "Reserva registrada para {$reserva->nombre_completo} — Mesa {$reserva->mesa->numero}, {$reserva->fecha->format('d/m/Y')} a las {$reserva->hora_reserva}.");
    }

    /**
     * Marca manualmente una reserva como que el cliente asistió (opcional desde admin).
     */
    public function asistio(Reserva $reserva)
    {
        if ($reserva->estado !== Reserva::ACTIVA) {
            return back()->with('error', 'Solo se pueden modificar reservas activas.');
        }

        $reserva->update(['estado' => Reserva::ASISTIO]);

        return back()->with('success', 'Reserva marcada como Asistió.');
    }

    // ─── Privado ──────────────────────────────────────────────────────────────

    /**
     * Libera automáticamente las mesas cuya reserva ya venció (> 30 min).
     * Se llama en index() para que ocurra en cada visita al historial.
     */
    private function liberarReservasVencidas(): void
    {
        $reservasActivas = Reserva::activas()->deHoy()->with('mesa')->get();

        foreach ($reservasActivas as $reserva) {
            if ($reserva->estaVencida()) {
                $reserva->update(['estado' => Reserva::VENCIDA]);

                // Solo liberar la mesa si sigue en estado reservada
                if ($reserva->mesa->estado === \App\Models\Mesa::RESERVADA) {
                    $reserva->mesa->update(['estado' => \App\Models\Mesa::DISPONIBLE]);
                }
            }
        }
    }
}
