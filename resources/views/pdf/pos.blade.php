<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket #{{ $pedido->id }}</title>
    <style>
        /* CSS optimizado para tiqueteras térmicas (80mm o 58mm) */
        @page {
            margin: 0;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            margin: 0;
            padding: 5mm;
            width: 70mm; /* Aprox 80mm roll, restando margins */
            color: #000;
            background: #fff;
            font-size: 12px;
            line-height: 1.2;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .border-top { border-top: 1px dashed #000; margin-top: 5px; padding-top: 5px; }
        .border-bottom { border-bottom: 1px dashed #000; margin-bottom: 5px; padding-bottom: 5px; }
        
        .header { margin-bottom: 10px; }
        .logo { font-size: 18px; font-weight: bold; margin: 0; }
        
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 2px 0; vertical-align: top; }
        th { font-weight: normal; border-bottom: 1px dashed #000; padding-bottom: 3px; margin-bottom: 3px; }
        
        .item-name { display: block; max-width: 40mm; word-wrap: break-word; }
        
        .total-box { font-size: 14px; margin-top: 10px; }
        .footer { margin-top: 15px; font-size: 10px; }

        @media print {
            .no-print { display: none; }
            body { width: 100%; padding: 0; }
        }
    </style>
</head>
<body onload="window.print(); window.onafterprint = () => window.close();">

    <div class="no-print" style="margin-bottom: 20px; background: #eee; padding: 10px; text-align: center; font-family: sans-serif;">
        <p>Se está enviando a imprimir...</p>
        <button onclick="window.print()" style="padding: 10px 20px; font-size: 16px;">Reintentar Impresión</button>
        <button onclick="window.close()" style="padding: 10px 20px; font-size: 16px;">Cerrar</button>
    </div>

    <div class="header text-center">
        <h1 class="logo">STACIÓN 79</h1>
        <p style="margin: 2px 0;">Restobar & Grill</p>
        <div class="border-bottom"></div>
        <p style="margin: 2px 0;">Ticket: #{{ str_pad($pedido->id, 6, '0', STR_PAD_LEFT) }}</p>
        <p style="margin: 2px 0;">Fecha: {{ $pedido->created_at->format('d/m/Y H:i') }}</p>
        <p style="margin: 2px 0;">Mesa: {{ $pedido->mesa->numero }}</p>
        <p style="margin: 2px 0;">Atiende: {{ $pedido->mesero->name }}</p>
        <div class="border-bottom"></div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-left">Cant</th>
                <th class="text-left">Descripción</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pedido->detalles as $detalle)
            <tr>
                <td class="text-left">{{ $detalle->cantidad }}</td>
                <td class="text-left"><span class="item-name">{{ $detalle->producto->nombre }}</span></td>
                <td class="text-right">{{ number_format($detalle->subtotal, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="border-top total-box text-right font-bold">
        <table style="width: 100%;">
            <tr>
                <td class="text-left">TOTAL S/</td>
                <td class="text-right">{{ number_format($pedido->total, 2) }}</td>
            </tr>
        </table>
    </div>

    <div class="text-center font-bold" style="margin-top: 5px;">
        PAGO: {{ $pedido->pago ? strtoupper($pedido->pago->metodo_pago) : 'PENDIENTE' }}
    </div>

    <div class="footer text-center border-top">
        <p style="margin: 2px 0;">¡Gracias por su visita!</p>
        <p style="margin: 2px 0;">Este ticket es para control interno.</p>
        <br>
        <p>.</p>
    </div>

</body>
</html>
