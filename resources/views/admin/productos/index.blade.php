@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-black">Catálogo de Productos</h1>
    <a href="{{ route('admin.productos.create') }}" class="btn btn-primary">+ Nuevo Producto</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Imagen</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Disponible</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($productos as $prod)
                <tr>
                    <td>
                        @if($prod->imagen)
                            <img src="{{ asset('storage/'.$prod->imagen) }}" class="w-12 h-12 object-cover rounded shadow-sm">
                        @else
                            <div class="w-12 h-12 bg-surface-3 rounded flex items-center justify-center text-xl">🍽️</div>
                        @endif
                    </td>
                    <td class="font-bold">{{ $prod->nombre }}</td>
                    <td>{{ $prod->categoria->nombre }}</td>
                    <td class="text-brand font-bold">S/ {{ number_format($prod->precio, 2) }}</td>
                    <td>
                        @if($prod->disponible) <span class="badge badge-success">Sí</span>
                        @else <span class="badge badge-danger">No</span>
                        @endif
                    </td>
                    <td class="flex gap-2">
                        <a href="{{ route('admin.productos.edit', $prod) }}" class="btn btn-ghost">Editar</a>
                        <form action="{{ route('admin.productos.destroy', $prod) }}" method="POST" onsubmit="return confirm('¿Eliminar producto?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection