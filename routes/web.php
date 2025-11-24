<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;


// Importamos los controladores de la carpeta Web con alias para evitar conflictos
// Asegúrate de que tus controladores existan en app/Http/Controllers/Web/
use  App\Http\Controllers\Web\CategoryController as CategoryWebController;
use App\Http\Controllers\Web\ComputerController as ComputerWebController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    
    // Dashboard principal
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    // --- RUTAS DE CATEGORÍAS ---
    // Route::resource crea automáticamente las rutas: index, create, store, show, edit, update, destroy
    // El prefijo para los nombres será 'web.categories.index', 'web.categories.create', etc.
    Route::resource('categories', CategoryWebController::class)
        ->names('web.categories');

    // --- RUTAS DE COMPUTADORES ---
    // Igual para computadores. Prefijo: 'web.computers.index', etc.
    Route::resource('computers', ComputerWebController::class)
        ->names('web.computers');
});