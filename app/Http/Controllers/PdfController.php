<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Pedido;

class PdfController extends Controller
{
    /**
     * Generar Boleta Digital en PDF (Formato Carta/A4) para descargar.
     */
    public function boleta(Pedido $pedido)
    {
        $pedido->load(['detalles.producto', 'mesa', 'mesero', 'pago']);

        $pdf = Pdf::loadView('pdf.boleta', compact('pedido'));

        return $pdf->download('boleta_'.$pedido->id.'.pdf');
    }

    /**
     * Retornar vista HTML pura optimizada para imprimir en tiquetera térmica.
     */
    public function pos(Pedido $pedido)
    {
        $pedido->load(['detalles.producto', 'mesa', 'mesero', 'pago']);

        return view('pdf.pos', compact('pedido'));
    }
}