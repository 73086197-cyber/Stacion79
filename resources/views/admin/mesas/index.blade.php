@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-black">Gestión de Mesas</h1>
    <a href="{{ route('admin.mesas.create') }}" class="btn btn-primary">+ Nueva Mesa</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Número</th>
                    <th>Estado Actual</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mesas as $mesa)
                <tr>
                    <td class="font-bold text-lg">Mesa {{ $mesa->numero }}</td>
                    <td>
                        @if($mesa->estado == 'disponible') <span class="badge badge-success">Disponible</span>
                        @elseif($mesa->estado == 'ocupada') <span class="badge badge-danger">Ocupada</span>
                        @else <span class="badge badge-warning">Reservada</span>
                        @endif
                    </td>
                    <td class="flex gap-2">
                        <a href="{{ route('admin.mesas.edit', $mesa) }}" class="btn btn-ghost">Editar</a>
                        <form action="{{ route('admin.mesas.destroy', $mesa) }}" method="POST" onsubmit="return confirm('¿Eliminar mesa?');">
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