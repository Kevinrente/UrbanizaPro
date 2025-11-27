<?php

// Asegúrate de que estos controladores estén importados
use App\Http\Controllers\NoticiaController;
use App\Http\Controllers\ProfileController; 
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\FinanciamientoController; // <-- Este alias YA existe
use App\Http\Controllers\TerrenoController;
use App\Http\Controllers\CasaController;

/*
|--------------------------------------------------------------------------
| Rutas Web de UrbanizaPro
|--------------------------------------------------------------------------
*/

// [RUTAS DE PERFIL] - BLOQUE FALTANTE (Necesario para el menú)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// [RUTAS DE REDIRECCIÓN Y DASHBOARD]

// RUTA DASHBOARD (PUENTE)
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth'])->name('dashboard'); 


// --- 1. RUTAS PÚBLICAS (Frontend) ---
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('noticias.public'); 
})->name('welcome');

Route::get('/noticias', [NoticiaController::class, 'indexPublic'])->name('noticias.public');
Route::get('/financiamiento', [FinanciamientoController::class, 'indexPublic'])->name('financiamiento.public');
Route::get('/noticias/{noticia}', [NoticiaController::class, 'showPublic'])->name('noticias.show');
// --- 2. RUTAS DE AUTENTICACIÓN (Breeze) ---
require __DIR__.'/auth.php';


// --- 3. RUTAS PROTEGIDAS (ADMIN) ---
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    
    // El destino final del Admin.
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // CRUD de Noticias (Módulo Vertical 1)
    Route::resource('noticias', NoticiaController::class)->except(['index'])->names('admin.noticias');
    Route::get('noticias', [NoticiaController::class, 'indexAdmin'])->name('admin.noticias.index');

    // CORRECCIÓN CLAVE: Usar el alias del controlador importado
    Route::resource('financiamiento', FinanciamientoController::class)->names('admin.financiamiento');

    Route::resource('terrenos', App\Http\Controllers\TerrenoController::class)->names('admin.terrenos');
    Route::post('terrenos/{terreno}/publish', [TerrenoController::class, 'publish'])->name('admin.terrenos.publish');

    Route::resource('casas', App\Http\Controllers\CasaController::class)->names('admin.casas');
    Route::post('casas/{casa}/publish', [CasaController::class, 'publish'])->name('admin.casrenos.publish');

});