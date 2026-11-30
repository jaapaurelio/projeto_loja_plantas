<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\PlantaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Health check para Render (sem BD, sem lógica complexa)
Route::get('/health', function () {
    return response('OK', 200)->header('Content-Type', 'text/plain');
});

Route::get('/', [PlantaController::class, 'index'])->name('plantas.index');
Route::get('/plantas/{planta}', [PlantaController::class, 'show'])->name('plantas.show');
Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
Route::get('/categorias/{categoria}', [CategoriaController::class, 'show'])->name('categorias.show');
Route::get('/contacto', [ContactoController::class, 'create'])->name('contacto');
Route::post('/contacto', [ContactoController::class, 'store'])->name('contacto.store');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/categorias', [CategoriaController::class, 'adminIndex'])->name('categorias.index');
    Route::get('/categorias/criar', [CategoriaController::class, 'create'])->name('categorias.create');
    Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');
    Route::get('/categorias/{categoria}/editar', [CategoriaController::class, 'edit'])->name('categorias.edit');
    Route::patch('/categorias/{categoria}', [CategoriaController::class, 'update'])->name('categorias.update');
    Route::delete('/categorias/{categoria}', [CategoriaController::class, 'destroy'])->name('categorias.destroy');
    Route::get('/plantas', [PlantaController::class, 'adminIndex'])->name('plantas.index');
    Route::get('/plantas/criar', [PlantaController::class, 'create'])->name('plantas.create');
    Route::post('/plantas', [PlantaController::class, 'store'])->name('plantas.store');
    Route::get('/plantas/{planta}/editar', [PlantaController::class, 'edit'])->name('plantas.edit');
    Route::patch('/plantas/{planta}', [PlantaController::class, 'update'])->name('plantas.update');
    Route::delete('/plantas/{planta}', [PlantaController::class, 'destroy'])->name('plantas.destroy');
});

require __DIR__.'/auth.php';
