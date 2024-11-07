<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\Login\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\EntradaController;
use App\Http\Controllers\ProductoEntradaController;

Route::post('/register_client', [ClientController::class, 'store']);
Route::post('/login_client', [ClientController::class, 'login']);
Route::middleware('auth:api')->post('/logout_user', [UserController::class, 'logout']);
Route::middleware('auth:api')->patch('update_user', [UserController::class, 'update']);
Route::middleware('auth:api')->put('delete_user', [UserController::class, 'destroy']);


Route::group(
    [
        'middleware' => 'api',
        'prefix' => 'product'
    ],
    function () {
        Route::middleware('auth:api')->post('/register', [ProductoController::class, 'store']);
        Route::middleware('auth:api')->post('/entrada', [ProductoEntradaController::class, 'store']);

    }
);


Route::middleware('auth:api')->post('/register_entrada', [EntradaController::class, 'store']);





