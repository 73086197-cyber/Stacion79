@extends('layouts.admin')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.mesas.index') }}" class="btn btn-ghost">← Volver</a>
    <h1 class="text-2xl font-black">Nueva Mesa</h1>
</div>

<div class="card max-w-xl">
    <form action="{{ route('admin.mesas.store') }}" method="POST" class="card-body">
        @csrf
        <div class="mb-4">
            <label class="form-label">Número o Nombre de Mesa</label>
            <input type="text" name="numero" class="form-control" value="{{ old('numero') }}" placeholder="Ej: 12 o VIP 1" required>
        </div>
        
        <div class="mb-6">
            <label class="form-label">Estado Inicial</label>
            <select name="estado" class="form-control form-select" required>
                <option value="disponible" {{ old('estado') == 'disponible' ? 'selected' : '' }}>Disponible</option>
                <option value="ocupada" {{ old('estado') == 'ocupada' ? 'selected' : '' }}>Ocupada</option>
            </select>
            <p class="text-xs text-text-muted mt-2">
                ⚠️ Para crear una mesa "Reservada", primero guárdela como Disponible y luego registre la reserva en el <a href="{{ route('admin.reservas.index') }}" class="text-brand font-bold underline">Módulo de Reservas</a>.
            </p>
        </div>

        <button type="submit" class="btn btn-primary w-full">Guardar Mesa</button>
    </form>
</div>
@endsection