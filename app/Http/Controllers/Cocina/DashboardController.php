<?php

namespace App\Http\Controllers\Cocina;

use App\Http\Controllers\Controller;
use App\Models\Mesa;
use App\Models\Pedido;

class DashboardController extends Controller
{
    public function index()
    {
        // Redirige directamente a la vista de comandas
        return redirect()->route('cocina.dashboard');
    }
}
