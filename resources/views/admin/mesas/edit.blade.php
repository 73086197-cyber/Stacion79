@extends('layouts.admin')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.mesas.index') }}" class="btn btn-ghost">← Volver</a>
    <h1 class="text-2xl font-black">Editar Mesa: {{ $mesa->numero }}</h1>
</div>

<div class="card max-w-xl">
    <form action="{{ route('admin.mesas.update', $mesa) }}" method="POST" class="card-body">
        @csrf @method('PUT')
        <div class="mb-4">
            <label class="form-label">Número o Nombre de Mesa</label>
            <input type="text" name="numero" class="form-control" value="{{ old('numero', $mesa->numero) }}" required>
        </div>
        
        <div class="mb-6">
            <label class="form-label">Estado Actual</label>
            <select name="estado" class="form-control form-select" required>
                <option value="disponible" {{ old('estado', $mesa->estado) == 'disponible' ? 'selected' : '' }}>Disponible</option>
                <option value="ocupada" {{ old('estado', $mesa->estado) == 'ocupada' ? 'selected' : '' }}>Ocupada</option>
            </select>
            <p class="text-xs text-text-muted mt-2">
                ⚠️ Para poner la mesa en estado "Reservada", debe crear una reserva oficial en el <a href="{{ route('admin.reservas.index') }}" class="text-brand font-bold underline">Módulo de Reservas</a>.
            </p>
        </div>

        <button type="submit" class="btn btn-primary w-full">Actualizar Mesa</button>
    </form>
</div>
@endsection
