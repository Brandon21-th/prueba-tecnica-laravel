<?php

namespace App\Http\Controllers;

use App\Models\Lote;
use App\Models\Vendedor;
use Inertia\Inertia;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('Dashboard', [
            'countLotes' => Lote::count(),
            'countVendedores' => Vendedor::count(),
        ]);
    }
}