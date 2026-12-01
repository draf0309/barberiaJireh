<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContadorController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Barbería Jireh
|--------------------------------------------------------------------------
*/

// Landing page pública
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Panel admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/estado', [ContadorController::class, 'estado'])->name('estado');
    Route::post('/incrementar', [ContadorController::class, 'incrementar'])->name('incrementar');
    Route::post('/decrementar', [ContadorController::class, 'decrementar'])->name('decrementar');
    Route::post('/volver',      [ContadorController::class, 'volver'])->name('volver');
    Route::post('/resetear',    [ContadorController::class, 'resetear'])->name('resetear');
});
