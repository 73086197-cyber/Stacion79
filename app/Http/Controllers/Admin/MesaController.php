<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mesa;
use Illuminate\Http\Request;

class MesaController extends Controller
{
    public function index()
    {
        $mesas = Mesa::orderBy('numero')->get();
        return view('admin.mesas.index', compact('mesas'));
    }

    public function create()
    {
        return view('admin.mesas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero' => 'required|unique:mesas,numero|max:10',
            'estado' => 'required|in:disponible,ocupada,reservada',
        ]);

        Mesa::create($request->only('numero', 'estado'));

        return redirect()
            ->route('admin.mesas.index')
            ->with('success', 'Mesa creada correctamente.');
    }

    public function edit(Mesa $mesa)
    {
        return view('admin.mesas.edit', compact('mesa'));
    }

    public function update(Request $request, Mesa $mesa)
    {
        $request->validate([
            'numero' => 'required|max:10|unique:mesas,numero,' . $mesa->id,
            'estado' => 'required|in:disponible,ocupada,reservada',
        ]);

        $mesa->update($request->only('numero', 'estado'));

        return redirect()
            ->route('admin.mesas.index')
            ->with('success', 'Mesa actualizada correctamente.');
    }

    public function destroy(Mesa $mesa)
    {
        // Solo permitir eliminar mesas sin pedidos activos
        if ($mesa->pedidos()->activos()->exists()) {
            return back()->with('error', 'No se puede eliminar una mesa con pedidos activos.');
        }

        $mesa->delete();

        return redirect()
            ->route('admin.mesas.index')
            ->with('success', 'Mesa eliminada.');
    }
}
