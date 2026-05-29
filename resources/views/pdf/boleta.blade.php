<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Boleta de Venta - Pedido #{{ $pedido->id }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #ea580c;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #ea580c;
            margin: 0;
        }
        .info {
            text-align: right;
            font-size: 14px;
            margin-top: -40px;
            color: #666;
        }
        .details {
            width: 100%;
            margin-bottom: 30px;
        }
        .details td {
            padding: 5px;
            font-size: 14px;
        }
        .details strong {
            color: #444;
        }
        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table.items th {
            background-color: #f9fafb;
            color: #444;
            padding: 10px;
            text-align: left;
            border-bottom: 2px solid #ddd;
        }
        table.items td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .text-right {
            text-align: right !important;
        }
        .total-row td {
            font-size: 18px;
            font-weight: bold;
            color: #ea580c;
            border-top: 2px solid #ddd;
            padding-top: 15px;
        }
        .footer {
            text-align: center;
            margin-top: 50px;
            font-size: 12px;
            color: #888;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1 class="logo">🍽️ Stación 79</h1>
        <p style="margin: 5px 0; color: #666;">El mejor restobar de la ciudad</p>
    </div>
    
    <div class="info">
        <p><strong>Comprobante Electrónico</strong></p>
        <p>Fecha: {{ $pedido->created_at->format('d/m/Y H:i') }}</p>
        <p>Pedido #: {{ str_pad($pedido->id, 6, '0', STR_PAD_LEFT) }}</p>
    </div>

    <table class="details">
        <tr>
            <td><strong>Mesa:</strong> {{ $pedido->mesa->numero }}</td>
            <td><strong>Atendido por:</strong> {{ $pedido->mesero->name }}</td>
        </tr>
        <tr>
            <td><strong>Estado:</strong> {{ strtoupper(str_replace('_', ' ', $pedido->estado)) }}</td>
            <td><strong>Método de Pago:</strong> {{ $pedido->pago ? strtoupper($pedido->pago->metodo_pago) : 'PENDIENTE' }}</td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Cant.</th>
                <th>Descripción</th>
                <th class="text-right">P. Unit</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pedido->detalles as $detalle)
            <tr>
                <td>{{ $detalle->cantidad }}</td>
                <td>{{ $detalle->producto->nombre }}</td>
                <td class="text-right">S/ {{ number_format($detalle->precio, 2) }}</td>
                <td class="text-right">S/ {{ number_format($detalle->subtotal, 2) }}</td>
            </tr>
            @endforeach
            
            <tr class="total-row">
                <td colspan="3" class="text-right">TOTAL A PAGAR:</td>
                <td class="text-right">S/ {{ number_format($pedido->total, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>¡Gracias por su preferencia!</p>
        <p>Este documento es una representación impresa de la boleta electrónica generada por el sistema Stación 79.</p>
    </div>

</body>
</html>