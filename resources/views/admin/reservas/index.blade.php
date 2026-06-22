@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-black">Gestión de Reservas</h1>
    <a href="{{ route('admin.reservas.create') }}" class="btn btn-primary">+ Nueva Reserva</a>
</div>

{{-- Filtros --}}
<form method="GET" class="card p-4 mb-6 flex flex-wrap gap-4 items-end">
    <div>
        <label class="form-label">Fecha</label>
        <input type="date" name="fecha" value="{{ request('fecha') }}" class="form-control">
    </div>
    <div>
        <label class="form-label">Estado</label>
        <select name="estado" class="form-control form-select">
            <option value="">Todos</option>
            <option value="activa"    {{ request('estado') === 'activa'    ? 'selected' : '' }}>Activa</option>
            <option value="vencida"   {{ request('estado') === 'vencida'   ? 'selected' : '' }}>Vencida / No asistió</option>
            <option value="asistio"   {{ request('estado') === 'asistio'   ? 'selected' : '' }}>Asistió</option>
        </select>
    </div>
    <div>
        <label class="form-label">DNI</label>
        <input type="text" name="dni" value="{{ request('dni') }}" placeholder="Buscar por DNI..." class="form-control">
    </div>
    <button type="submit" class="btn btn-primary">Filtrar</button>
    <a href="{{ route('admin.reservas.index') }}" class="btn btn-ghost">Limpiar</a>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Mesa</th>
                    <th>Cliente</th>
                    <th>DNI</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Hora Límite</th>
                    <th>Estado</th>
                    <th>Notas</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservas as $reserva)
                <tr>
                    <td class="font-bold text-lg">Mesa {{ $reserva->mesa->numero }}</td>
                    <td>
                        <div class="font-bold">{{ $reserva->nombre_completo }}</div>
                    </td>
                    <td class="font-mono text-sm">{{ $reserva->dni_cliente }}</td>
                    <td>{{ $reserva->fecha->format('d/m/Y') }}</td>
                    <td class="font-bold">{{ $reserva->hora_reserva }}</td>
                    <td class="text-xs text-text-muted">{{ $reserva->horaLimite() }}</td>
                    <td>
                        @if($reserva->estado === 'activa')
                            <span class="badge badge-success">Activa</span>
                        @elseif($reserva->estado === 'vencida')
                            <span class="badge badge-danger">Vencida / No asistió</span>
                        @else
                            <span class="badge badge-primary">Asistió</span>
                        @endif
                    </td>
                    <td class="text-sm text-text-muted max-w-xs truncate">{{ $reserva->notas ?: '—' }}</td>
                    <td>
                        @if($reserva->estado === 'activa')
                        <form action="{{ route('admin.reservas.asistio', $reserva) }}" method="POST"
                              onsubmit="return confirm('¿Marcar esta reserva como asistida?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">Llegó</button>
                        </form>
                        @else
                            <span class="text-text-muted text-xs">Sin acciones</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-10 text-text-muted">
                        No hay reservas registradas. <a href="{{ route('admin.reservas.create') }}" class="text-primary underline">Crear la primera reserva</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-outline">
        {{ $reservas->links('pagination::tailwind') }}
    </div>
</div>
@endsection
