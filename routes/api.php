<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PresentacionController;
use App\Http\Controllers\PaginaController;


// ------------- CATEGORIAS ---------------
Route::get('/listar_categorias', [CategoriaController::class, 'index']);
Route::middleware('auth:api')->post('/crear_categoria', [CategoriaController::class, 'store']);
Route::middleware('auth:api')->put('/editar_categoria', [CategoriaController::class, 'edit']);
// ------------- PRESENTACIONES ---------------
Route::get('/listar_presentaciones', [PresentacionController::class, 'index']);
Route::middleware('auth:api')->put('/editar_presentacion', [PresentacionController::class, 'edit']);
Route::middleware('auth:api')->post('/crear_presentacion', [PresentacionController::class, 'store']);
// ------------- USERS ---------------
Route::middleware('auth:api')->get('/ver_user', [UserController::class, 'show']);
Route::post('/register_user', [UserController::class, 'storeUser']);
Route::post('/register_client', [UserController::class, 'storeClient']);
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
Route::get('/lotes', [LoteController::class, 'index']);

Route::middleware('auth:api')->post('/registerEntradaLote', [LoteController::class, 'registerEntradaLote']);
Route::middleware('auth:api')->post('/registerCompraLote', [LoteController::class, 'registerCompraLote']);


// Route::middleware('auth:api')->post('/register_entrada', [EntradaController::class, 'store']);

//------------ PAGINAS ---------------
Route::middleware('auth:api')->post('/register_page', [PaginaController::class, 'store']);
Route::get('/show_page/{page}', [PaginaController::class, 'show']);


