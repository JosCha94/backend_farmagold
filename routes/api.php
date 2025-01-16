<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\EntradaLoteController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\CategoriaController;


// ------------- CATEGORIAS ---------------
Route::get('/listar_categorias', [CategoriaController::class, 'index']);
Route::middleware('auth:api')->post('/crear_categoria', [CategoriaController::class, 'store']);


// ------------- USERS ---------------
Route::post('/register_user', [UserController::class, 'store']);
Route::post('/register_client', [ClientController::class, 'store']);
Route::post('/login_user', [UserController::class, 'loginUser']);
Route::post('/login_client', [UserController::class, 'loginClient']);
Route::middleware('auth:api')->post('/logout_user', [UserController::class, 'logout']);
Route::middleware('auth:api')->patch('update_user', [UserController::class, 'update']);
Route::middleware('auth:api')->put('delete_user', [UserController::class, 'destroy']);


// ------------- PRODUCTOS ---------------
Route::group(
    [
        'middleware' => 'api',
        'prefix' => 'product'
    ],
    function () {
        Route::middleware('auth:api')->post('/register', [ProductoController::class, 'store']);
        Route::middleware('auth:api')->post('/lote', [LoteController::class, 'store']);

    }
);

Route::get('/productos/{categoria}', [ProductoController::class, 'productsxcategory']);
Route::get('/lotes/{producto}', [ProductoController::class, 'lotesxproduct']);

Route::middleware('auth:api')->post('/registerEntradaLote', [LoteController::class, 'registerEntradaLote']);
Route::middleware('auth:api')->post('/registerCompraLote', [LoteController::class, 'registerCompraLote']);


// Route::middleware('auth:api')->post('/register_entrada', [EntradaController::class, 'store']);





