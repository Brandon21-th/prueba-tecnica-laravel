<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\VendedorController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use App\Models\Lote;
use App\Models\Vendedor;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard', [
        'countLotes' => Lote::count(),
        'countVendedores' => Vendedor::count(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Rutas para Lotes
    Route::resource('lotes', LoteController::class);
    Route::get('/lotes', [LoteController::class, 'index'])->name('lotes.index');
    Route::post('/lotes', [LoteController::class, 'store'])->name('lotes.store');

    // Rutas para Vendedores
    Route::resource('vendedores', VendedorController::class);
    Route::get('/vendedores', [VendedorController::class, 'index'])->name('vendedores.index');
    Route::post('/vendedores/importar', [VendedorController::class, 'importar'])->name('vendedores.importar');

    Route::get('/api/lotes/{lote}/vendedores', function (App\Models\Lote $lote) {
    return response()->json([
        'lote' => $lote->nombre,
        'vendedores' => $lote->vendedores
    ]);
});
});

require __DIR__.'/auth.php';
