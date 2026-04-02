<?php

use App\Http\Controllers\clienteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/clientes/check-documento', [ClienteController::class, 'checkDocumento'])->name('api.clientes.check_documento'); // <--- ¡Nombre corregido!
Route::post('/clientes/store-modal', [clienteController::class, 'store'])->name('api.clientes.store-modal');
Route::post('/clientes/store-ajax', [clienteController::class, 'storeAjax'])->name('clientes.storeAjax');

Route::post('/clientes/store-modal', [ClienteController::class, 'storeAjax'])->name('api.clientes.store-modal');