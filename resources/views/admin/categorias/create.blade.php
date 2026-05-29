@extends('layouts.admin')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.categorias.index') }}" class="btn btn-ghost">← Volver</a>
    <h1 class="text-2xl font-black">Nueva Categoría</h1>
</div>

<div class="card max-w-xl">
    <form action="{{ route('admin.categorias.store') }}" method="POST" class="card-body">
        @csrf
        <div class="mb-4">
            <label class="form-label">Nombre de la Categoría</label>
            <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
        </div>
        
        <div class="mb-4">
            <label class="form-label">Descripción (Opcional)</label>
            <textarea name="descripcion" class="form-control" rows="2">{{ old('descripcion') }}</textarea>
        </div>

        <div class="mb-6">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="activo" value="1" class="w-5 h-5 rounded text-brand" checked>
                <span class="font-bold text-text">Categoría Activa (Visible en el menú)</span>
            </label>
        </div>

        <button type="submit" class="btn btn-primary w-full">Guardar Categoría</button>
    </form>
</div>
@endsection
