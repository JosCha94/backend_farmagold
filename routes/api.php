<?php
use App\Http\Controllers\CorreoController;
use App\Http\Controllers\MailController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PresentacionController;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\CategoriasProductosController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\PHPMailerController;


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

Route::group(
    [
        'middleware' => 'api',
        'prefix' => 'user'
    ],
    function () {
        Route::middleware('auth:api')->get('/ver', [UserController::class, 'show']);
        Route::post('/register', [UserController::class, 'storeUser']);
        Route::post('/register_client', [UserController::class, 'storeClient']);
        Route::post('/login', [UserController::class, 'loginUser']);
        Route::post('/login_client', [UserController::class, 'loginClient']);
        Route::middleware('auth:api')->post('/logout', [UserController::class, 'logout']);
        Route::middleware('auth:api')->patch('update', [UserController::class, 'update']);
        Route::middleware('auth:api')->put('delete', [UserController::class, 'destroy']);

    }
);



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
        Route::get('/{categoria}', [ProductoController::class, 'productsxcategory']);

    }
);


// ------------- LOTES ---------------

Route::group(
    [
        'middleware' => 'api',
        'prefix' => 'lotes'
    ],
    function () {
        Route::get('/listar', [LoteController::class, 'index']);
        Route::get('/{producto}', [LoteController::class, 'lotesxproduct']);
        Route::middleware('auth:api')->post('/registerCompra', [LoteController::class, 'registerCompra']);
        Route::middleware('auth:api')->post('/registerEntrada', [LoteController::class, 'registerEntrada']);
        Route::middleware('auth:api')->post('/reservar', [LoteController::class, 'reservaLote']);

    }
);

//------------ PAGINAS ---------------

Route::group(
    [
        'middleware' => 'api',
        'prefix' => 'pages'
    ],
    function () {
        // Route::middleware('auth:api')->post('/register', [PaginaController::class, 'store']);
        Route::post('/register', [PaginaController::class, 'store']);
        Route::get('/show/{page}', [PaginaController::class, 'show']);
    }
);


Route::post('/liberarStock', [LoteController::class, 'LiberarStock']);


Route::post('/create-payment-intent', [StripeController::class, 'StripePaymentIntent']);


Route::post('/send-email', [CorreoController::class, 'sendTestEmail']);
Route::post('/send-repartidor-email', [CorreoController::class, 'RecartidorEmail']);


Route::post('/register', [MailController::class, 'register']);
