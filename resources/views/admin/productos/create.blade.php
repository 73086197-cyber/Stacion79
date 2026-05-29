@extends('layouts.admin')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.productos.index') }}" class="btn btn-ghost">← Volver</a>
    <h1 class="text-2xl font-black">Nuevo Producto</h1>
</div>

<div class="card max-w-2xl">
    <form action="{{ route('admin.productos.store') }}" method="POST" enctype="multipart/form-data" class="card-body">
        @csrf
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div class="col-span-2">
                <label class="form-label">Nombre del Producto</label>
                <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
            </div>
            <div class="col-span-2">
                <label class="form-label">Descripción Corta (Opcional)</label>
                <textarea name="descripcion" class="form-control" rows="2">{{ old('descripcion') }}</textarea>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="form-label">Categoría</label>
                <select name="categoria_id" class="form-control form-select" required>
                    @foreach($categorias as $cat)
                        <option value="{{ $cat->id }}" {{ old('categoria_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Precio (S/)</label>
                <input type="number" step="0.01" min="0" name="precio" class="form-control text-brand font-bold" value="{{ old('precio') }}" required>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <label class="form-label">Imagen (Opcional)</label>
                <input type="file" name="imagen" class="form-control bg-surface-2" accept="image/*">
            </div>
            <div class="flex items-center mt-6">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="disponible" value="1" class="w-5 h-5 rounded text-brand" checked>
                    <span class="font-bold text-text">Disponible para la venta</span>
                </label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-full">Guardar Producto</button>
    </form>
</div>
@endsection