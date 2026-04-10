<?php

namespace App\Http\Controllers;

use App\Models\Lote;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LoteController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Lote::query();
        if ($request->has('search')) {
            $query->where('nombre', 'like', '%' . $request->search . '%')
                ->orWhere('identificador_unico', 'like', '%' . $request->search . '%');
        }
        return Inertia::render('Lotes/Index', [
            // Paginación de 10 en 10
            'lotes' => $query->paginate(10)->withQueryString(),
            'filters' => $request->only(['search'])
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'identificador_unico' => 'required|string|unique:lotes,identificador_unico',
        ]);

        Lote::create($validated);

        return redirect()->back()->with('success', 'Lote creado con éxito.');
    }

    public function edit(Lote $lote)
    {
        return Inertia::render('Lotes/Edit', [
            'lote' => $lote
        ]);
    }

    public function update(Request $request, Lote $lote)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'identificador_unico' => 'required|string|unique:lotes,identificador_unico,' . $lote->id,
        ]);

        $lote->update($validated);
        return redirect()->route('lotes.index')->with('success', 'Lote actualizado con éxito.');
    }

    public function destroy(Lote $lote)
    {

        if ($lote->vendedores()->count() > 0) {
            return redirect()->back()->with('error', 'No se puede eliminar: Este lote ya tiene vendedores asignados.');
        }

        $lote->delete();
        return redirect()->back()->with('success', 'Lote eliminado correctamente.');
    }
}
