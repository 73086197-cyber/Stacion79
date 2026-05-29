@extends('layouts.admin')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-ghost">← Volver</a>
    <h1 class="text-2xl font-black">Editar Usuario: {{ $usuario->name }}</h1>
</div>

<div class="card max-w-2xl">
    <form action="{{ route('admin.usuarios.update', $usuario) }}" method="POST" class="card-body">
        @csrf @method('PUT')
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="form-label">Nombre Completo</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $usuario->name) }}" required>
            </div>
            <div>
                <label class="form-label">Correo Electrónico</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $usuario->email) }}" required>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="form-label">Nueva Contraseña (Dejar en blanco para no cambiar)</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div>
                <label class="form-label">Confirmar Nueva Contraseña</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <label class="form-label">Rol del Usuario</label>
                <select name="role" class="form-control form-select" required>
                    <option value="mesero" {{ old('role', $usuario->role) == 'mesero' ? 'selected' : '' }}>Mesero</option>
                    <option value="cocina" {{ old('role', $usuario->role) == 'cocina' ? 'selected' : '' }}>Cocina</option>
                    <option value="admin" {{ old('role', $usuario->role) == 'admin' ? 'selected' : '' }}>Administrador</option>
                </select>
            </div>
            <div class="flex items-center mt-6">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="activo" value="1" class="w-5 h-5 rounded text-brand" {{ $usuario->activo ? 'checked' : '' }}>
                    <span class="font-bold text-text">Usuario Activo</span>
                </label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-full">Actualizar Usuario</button>
    </form>
</div>
@endsection
