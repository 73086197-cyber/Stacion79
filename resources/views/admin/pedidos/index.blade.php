@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-black">Supervisión de Pedidos</h1>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th># ID</th>
                    <th>Fecha / Hora</th>
                    <th>Mesa</th>
                    <th>Mesero</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pedidos as $pedido)
                <tr>
                    <td class="font-bold">#{{ $pedido->id }}</td>
                    <td>{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                    <td>Mesa {{ $pedido->mesa->numero }}</td>
                    <td>{{ $pedido->mesero->name }}</td>
                    <td class="font-bold text-brand">S/ {{ number_format($pedido->total, 2) }}</td>
                    <td>
                        <span class="badge {{ $pedido->estado == 'atendido' ? 'badge-success' : ($pedido->estado == 'cancelado' ? 'badge-danger' : 'badge-warning') }}">
                            {{ str_replace('_', ' ', $pedido->estado) }}
                        </span>
                    </td>
                    <td class="flex gap-2">
                        @if($pedido->estado == 'atendido' && $pedido->pago)
                            <a href="{{ route('admin.boleta.pdf', $pedido) }}" class="btn btn-ghost" title="Descargar Boleta PDF">📄 PDF</a>
                            <a href="{{ route('admin.pos.print', $pedido) }}" target="_blank" class="btn btn-ghost" title="Imprimir Ticket POS">🖨️ POS</a>
                        @endif
                        
                        @if(!$pedido->estaFinalizado())
                        <form action="{{ route('admin.pedidos.cancelar', $pedido) }}" method="POST" onsubmit="return confirm('¿Cancelar pedido forzosamente?');">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-danger">Cancelar</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="p-4 border-t border-surface-3">
        {{ $pedidos->links('pagination::tailwind') }}
    </div>
</div>
@endsection
