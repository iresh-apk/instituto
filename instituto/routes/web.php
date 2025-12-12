<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Route;

// Ruta para cambio de idioma
Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');

// Rutas publicas
Route::view('/', 'main')->name('main');
Route::view('/about', 'about')->name('about');
Route::view('/contacto', 'contacto')->name('contacto');
Route::view('/noticias', 'noticias')->name('noticias');
Route::view('/referencias', 'referencias')->name('referencias');

// Rutas protegidas - solo usuarios autenticados
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    Route::get('/mensajes', function () {
        return view('mensajes');
    })->name('mensajes');
    
    // CRUD de Alumnos
    Route::resource('alumnos', AlumnoController::class);
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
