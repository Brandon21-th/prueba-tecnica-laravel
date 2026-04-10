<?php

namespace App\Services;

use App\Models\Vendedor;
use Illuminate\Support\Facades\Http;

class VendedorService
{
    public function importarVendedores(int $loteId)
    {
        // 1. Consumir la API de JSONPlaceholder
        $response = Http::get('https://jsonplaceholder.typicode.com/users');
        
        if ($response->successful()) {
            $usuarios = $response->json();

            // 2. Guardar en la base de datos
            foreach ($usuarios as $u) {
                Vendedor::updateOrCreate(
                    ['email' => $u['email']], // Si el email ya existe, lo actualiza
                    [
                        'nombre' => $u['name'],
                        'external_id' => $u['id'],
                        'lote_id' => $loteId, // Asignación obligatoria al lote seleccionado
                    ]
                );
            }
            return count($usuarios);
        }

        return 0;
    }
}