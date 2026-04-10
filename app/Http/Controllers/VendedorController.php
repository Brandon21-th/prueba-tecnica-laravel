<?php

namespace App\Http\Controllers;

use App\Models\Vendedor;
use App\Models\Lote;
use App\Services\VendedorService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class VendedorController extends Controller
{
    public function index(Request $request)
    {
        $query = Vendedor::with('lote'); // Carga la relación con la tabla lotes

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('nombre', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhereHas('lote', function ($q) use ($search) {
                    $q->where('nombre', 'like', "%{$search}%");
                });
        }

        return Inertia::render('Vendedores/Index', [
            'vendedores' => $query->paginate(10)->withQueryString(),
            'lotes' => Lote::all(), // Para el selector de importación
            'filters' => $request->only(['search'])
        ]);
    }

    public function importar(Request $request, VendedorService $service)
    {
        $request->validate([
            'lote_id' => 'required|exists:lotes,id'
        ]);

        $count = $service->importarVendedores($request->lote_id);

        return redirect()->back()->with('success', "¡Éxito! Se importaron $count vendedores.");
    }

    public function edit($id)
    {
        $vendedor = Vendedor::findOrFail($id);

        return Inertia::render('Vendedores/Edit', [
            'vendedor' => $vendedor,
            'lotes' => \App\Models\Lote::all()
        ]);
    }

    public function update(Request $request, $id) 
    {
        $vendedor = Vendedor::findOrFail($id);
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:vendedores,email,' . $vendedor->id,
            'lote_id' => 'required|exists:lotes,id',
        ]);

        $vendedor->update($request->all());
        return redirect()->route('vendedores.index')
            ->with('success', 'Vendedor actualizado con éxito');
    }

    public function destroy($id)
    {
        try {
            $vendedor = Vendedor::findOrFail($id);
            $vendedor->delete();

            return redirect()->back()->with('success', 'Vendedor eliminado correctamente');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'No se pudo eliminar el vendedor');
        }
    }
}
