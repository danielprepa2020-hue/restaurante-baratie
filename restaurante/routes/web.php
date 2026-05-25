<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlatilloController;
use App\Http\Controllers\OrdenController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->group(function () {

    Route::get('/menu', [OrdenController::class, 'menu'])
        ->name('menu');

    Route::post('/orden', [OrdenController::class, 'store'])
        ->name('orden.store');

    Route::get('/ordenes', [OrdenController::class, 'index'])
        ->name('ordenes.index');

});

Route::middleware(['auth', 'role:cocinero'])->group(function () {

    Route::resource('platillos', PlatilloController::class);

    Route::get(
        '/platillos/{id}/disponibilidad',
        [PlatilloController::class, 'cambiarDisponibilidad']
    )->name('platillos.disponibilidad');

    Route::get(
        '/orden/{id}/estado',
        [OrdenController::class, 'cambiarEstado']
    );

});

require __DIR__.'/auth.php';