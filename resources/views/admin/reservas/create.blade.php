@extends('layouts.admin')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.reservas.index') }}" class="btn btn-ghost">← Volver</a>
    <h1 class="text-2xl font-black">Nueva Reserva</h1>
</div>

<div class="card max-w-2xl">
    <form action="{{ route('admin.reservas.store') }}" method="POST" class="card-body">
        @csrf

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="form-label">DNI del Cliente <span class="text-danger">*</span></label>
                <input type="text" name="dni_cliente" class="form-control font-mono"
                       value="{{ old('dni_cliente') }}" placeholder="12345678" maxlength="15" required>
                @error('dni_cliente')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="form-label">Mesa Asignada <span class="text-danger">*</span></label>
                <select name="mesa_id" class="form-control form-select" required>
                    <option value="">— Selecciona una mesa —</option>
                    @foreach($mesas as $mesa)
                        <option value="{{ $mesa->id }}"
                            {{ old('mesa_id') == $mesa->id ? 'selected' : '' }}>
                            Mesa {{ $mesa->numero }}
                            @if($mesa->estado !== 'disponible') ({{ ucfirst($mesa->estado) }}) @endif
                        </option>
                    @endforeach
                </select>
                @error('mesa_id')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="form-label">Nombres <span class="text-danger">*</span></label>
                <input type="text" name="nombre_cliente" class="form-control"
                       value="{{ old('nombre_cliente') }}" required>
                @error('nombre_cliente')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="form-label">Apellidos <span class="text-danger">*</span></label>
                <input type="text" name="apellido_cliente" class="form-control"
                       value="{{ old('apellido_cliente') }}" required>
                @error('apellido_cliente')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="form-label">Fecha de Reserva <span class="text-danger">*</span></label>
                <input type="date" name="fecha" class="form-control"
                       value="{{ old('fecha', today()->format('Y-m-d')) }}"
                       min="{{ today()->format('Y-m-d') }}" required>
                @error('fecha')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="form-label">Hora de la Reserva <span class="text-danger">*</span></label>
                <input type="time" name="hora_reserva" class="form-control"
                       value="{{ old('hora_reserva') }}" required>
                <p class="text-xs text-text-muted mt-1">⚠️ Se dará 30 min de tolerancia al cliente.</p>
                @error('hora_reserva')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mb-6">
            <label class="form-label">Notas Adicionales (Opcional)</label>
            <textarea name="notas" class="form-control" rows="3"
                      placeholder="Ej: Mesa para cumpleaños, alergias, preferencias...">{{ old('notas') }}</textarea>
            @error('notas')<p class="text-danger text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="bg-surface-3 rounded-lg p-4 mb-6 text-sm text-text-muted">
            <strong class="text-primary">ℹ️ Información importante:</strong>
            <ul class="mt-2 space-y-1 list-disc list-inside">
                <li>Si la reserva es para <strong>hoy</strong>, la mesa cambiará automáticamente a estado <strong>"Reservada"</strong>.</li>
                <li>Si el cliente no llega en los <strong>30 minutos</strong> posteriores a la hora pactada, la mesa se liberará automáticamente.</li>
                <li>El mesero deberá ingresar el <strong>DNI del cliente</strong> para activar la mesa al momento de tomar el pedido.</li>
            </ul>
        </div>

        <button type="submit" class="btn btn-primary w-full text-lg py-4">
            Registrar Reserva
        </button>
    </form>
</div>
@endsection
