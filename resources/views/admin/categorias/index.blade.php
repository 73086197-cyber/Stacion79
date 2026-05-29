@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-black">Categorías de Menú</h1>
    <a href="{{ route('admin.categorias.create') }}" class="btn btn-primary">+ Nueva Categoría</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Productos Asignados</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categorias as $cat)
                <tr>
                    <td class="font-bold">{{ $cat->nombre }}</td>
                    <td class="text-sm text-text-muted">{{ $cat->descripcion ?: '-' }}</td>
                    <td><span class="badge badge-info">{{ $cat->productos_count }} platos</span></td>
                    <td>
                        @if($cat->activo) <span class="badge badge-success">Activo</span>
                        @else <span class="badge badge-danger">Inactivo</span>
                        @endif
                    </td>
                    <td class="flex gap-2">
                        <a href="{{ route('admin.categorias.edit', $cat) }}" class="btn btn-ghost">Editar</a>
                        @if($cat->productos_count == 0)
                        <form action="{{ route('admin.categorias.destroy', $cat) }}" method="POST" onsubmit="return confirm('¿Eliminar categoría?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
