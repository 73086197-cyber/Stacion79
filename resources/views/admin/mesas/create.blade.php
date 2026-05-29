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
                <option value="reservada" {{ old('estado') == 'reservada' ? 'selected' : '' }}>Reservada</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary w-full">Guardar Mesa</button>
    </form>
</div>
@endsection