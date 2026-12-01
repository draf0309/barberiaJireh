<?php

use App\Http\Controllers\ContadorController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Barbería Jireh
|--------------------------------------------------------------------------
*/

// Endpoint público para obtener el estado del contador (polling desde landing)
Route::get('/contador', [ContadorController::class, 'show'])->name('api.contador');
