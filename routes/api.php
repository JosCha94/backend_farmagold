<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PresentacionController;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\CategoriasProductosController;


// ------------- CATEGORIAS ---------------

Route::group(
    [
        'middleware' => 'api',
        'prefix' => 'categorias'
    ],
    function () {
        Route::get('/listar', [CategoriaController::class, 'index']);
        Route::middleware('auth:api')->post('/crear', [CategoriaController::class, 'store']);
        Route::middleware('auth:api')->put('/editar', [CategoriaController::class, 'edit']);
        // ---------- CATEGORIAS PRODUCTOS ---------------
        Route::get('/listarCategoriaProducto/{id}', [CategoriaController::class, 'show']);
        Route::middleware('auth:api')->delete('/delete', [CategoriaController::class, 'destroy']);
        Route::middleware('auth:api')->post('/asignar', [CategoriaController::class, 'create']);

    }
);


// ------------- CATEGORIASPRODUCTO ---------------

Route::group(
    [
        'middleware' => 'api',
        'prefix' => 'categoriasProductos'
    ],
    function () {

        Route::get('/listar/{id}', [CategoriasProductosController::class, 'show']);
        Route::middleware('auth:api')->delete('/delete', [CategoriasProductosController::class, 'destroy']);
        Route::middleware('auth:api')->post('/asignar', [CategoriasProductosController::class, 'store']);

    }
);
// ------------- PRESENTACIONES ---------------

Route::group(
    [
        'middleware' => 'api',
        'prefix' => 'presentaciones'
    ],
    function () {
        Route::get('/listar', [PresentacionController::class, 'index']);
        Route::middleware('auth:api')->put('/editar', [PresentacionController::class, 'edit']);
        Route::middleware('auth:api')->post('/crear', [PresentacionController::class, 'store']);
    }
);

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
        'prefix' => 'productos'
    ],
    function () {
        Route::get('/listar', [ProductoController::class, 'index']);
        Route::middleware('auth:api')->post('/crear', [ProductoController::class, 'store']);
        Route::middleware('auth:api')->put('/editar', [ProductoController::class, 'edit']);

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


