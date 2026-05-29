@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-black">Gestión de Usuarios</h1>
    <a href="{{ route('admin.usuarios.create') }}" class="btn btn-primary">+ Nuevo Usuario</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usuarios as $user)
                <tr>
                    <td class="font-bold">{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if($user->role == 'admin') <span class="badge badge-info">Admin</span>
                        @elseif($user->role == 'mesero') <span class="badge badge-warning">Mesero</span>
                        @else <span class="badge badge-success">Cocina</span>
                        @endif
                    </td>
                    <td>
                        @if($user->activo) <span class="badge badge-success">Activo</span>
                        @else <span class="badge badge-danger">Inactivo</span>
                        @endif
                    </td>
                    <td class="flex gap-2">
                        <a href="{{ route('admin.usuarios.edit', $user) }}" class="btn btn-ghost">Editar</a>
                        @if($user->id !== auth()->id())
                        <form action="{{ route('admin.usuarios.destroy', $user) }}" method="POST" onsubmit="return confirm('¿Eliminar usuario?');">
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
