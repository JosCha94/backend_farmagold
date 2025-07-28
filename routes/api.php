<?php
use App\Http\Controllers\CorreoController;
use App\Http\Controllers\EntradaController;
use App\Http\Controllers\FormaFarmaceuticaController;
use App\Http\Controllers\PedidosController;
use App\Http\Controllers\PresentacionComercialController;
use App\Http\Controllers\ProveedoresController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\UnidadMedidaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PresentacionController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\CategoriasProductosController;
use App\Http\Controllers\StripeController;


// ------------- CATEGORIAS ---------------

Route::group(
    [
        'middleware' => 'api',
        'prefix' => 'categorias'
    ],
    function () {
        Route::middleware(['jwt.cookie', 'jwt.auth'])->get('/listar', [CategoriaController::class, 'index']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1,6'])->post('/crear', [CategoriaController::class, 'store']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1,6'])->put('/editar', [CategoriaController::class, 'edit']);

    }
);


// ------------- CATEGORIASPRODUCTO ---------------

Route::group(
    [
        'middleware' => 'api',
        'prefix' => 'categoriasProductos'
    ],
    function () {

        Route::middleware(['jwt.cookie', 'jwt.auth'])->get('/listar/{id}', [CategoriasProductosController::class, 'show']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1,6'])->delete('/delete', [CategoriasProductosController::class, 'destroy']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1,6'])->post('/asignar', [CategoriasProductosController::class, 'store']);

    }
);
// ------------- PRESENTACIONES ---------------

Route::group(
    [
        'middleware' => 'api',
        'prefix' => 'presentaciones'
    ],
    function () {
        Route::middleware(['jwt.cookie', 'jwt.auth'])->get('/listar', [PresentacionController::class, 'index']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1,6'])->put('/editar', [PresentacionController::class, 'edit']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1,6'])->post('/crear', [PresentacionController::class, 'store']);
    }
);

// ------------- PRESENTACIONES COMERCIALES---------------

Route::group(
    [
        'middleware' => 'api',
        'prefix' => 'presentaciones_comercial'
    ],
    function () {
        Route::middleware(['jwt.cookie', 'jwt.auth'])->get('/listar', [PresentacionComercialController::class, 'index']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1,6'])->put('/editar', [PresentacionComercialController::class, 'edit']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1,6'])->post('/crear', [PresentacionComercialController::class, 'store']);
    }
);

// ------------- FORMAS FARMACEUTICAS---------------

Route::group(
    [
        'middleware' => 'api',
        'prefix' => 'formas_farmaceuticas'
    ],
    function () {
        Route::middleware(['jwt.cookie', 'jwt.auth'])->get('/listar', [FormaFarmaceuticaController::class, 'index']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1,6'])->put('/editar', [FormaFarmaceuticaController::class, 'edit']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1,6'])->post('/crear', [FormaFarmaceuticaController::class, 'store']);
    }
);

// ------------- UNIDADES DE MEDIDA ---------------

Route::group(
    [
        'middleware' => 'api',
        'prefix' => 'unidades_medida'
    ],
    function () {
        Route::middleware(['jwt.cookie', 'jwt.auth'])->get('/listar', [UnidadMedidaController::class, 'index']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1,6'])->put('/editar', [UnidadMedidaController::class, 'edit']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1,6'])->post('/crear', [UnidadMedidaController::class, 'store']);
    }
);

// ------------- MARCAS ---------------

Route::group(
    [
        'middleware' => 'api',
        'prefix' => 'marcas'
    ],
    function () {
        Route::middleware(['jwt.cookie', 'jwt.auth'])->get('/listar', [MarcaController::class, 'index']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1,6'])->put('/editar', [MarcaController::class, 'edit']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1,6'])->post('/crear', [MarcaController::class, 'store']);
    }
);

// ------------- PROVEEDORES ---------------

Route::group(
    [
        'middleware' => 'api',
        'prefix' => 'proveedores'
    ],
    function () {
        Route::middleware(['jwt.cookie', 'jwt.auth'])->get('/listar', [ProveedoresController::class, 'index']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1,6'])->put('/editar', [ProveedoresController::class, 'edit']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1,6'])->put('/editar2', [ProveedoresController::class, 'edit2']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1,6'])->post('/crear', [ProveedoresController::class, 'store']);
    }
);

// ------------- USERS ---------------

Route::group(
    [
        'middleware' => 'api',
        'prefix' => 'user'
    ],
    function () {

        Route::middleware(['jwt.cookie', 'jwt.auth'])->get('/ver', [UserController::class, 'show']);
        Route::middleware(['jwt.cookie', 'jwt.auth'])->get('/cliente', [UserController::class, 'client']);
        Route::middleware(['jwt.cookie', 'jwt.auth'])->put('/edit_usr', [UserController::class, 'edit']);
        Route::middleware(['jwt.cookie', 'jwt.auth'])->put('/update_pass', [UserController::class, 'update']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:2'])->delete('/delete_usr', [UserController::class, 'destroy']);
        Route::middleware(['jwt.cookie', 'jwt.auth'])->post('/register', [UserController::class, 'storeUser']);
        Route::post('/register_client', [UserController::class, 'storeClient']);
        Route::post('/login', [UserController::class, 'loginUser']);
        // Route::post('/login_client', [UserController::class, 'loginClient']);
        Route::middleware(['jwt.cookie', 'jwt.auth'])->post('/logout', [UserController::class, 'logoutUsr']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1'])->delete('/desactivar_user_admin', [UserController::class, 'DesactivarUser']);
    }
);



// ------------- PRODUCTOS ---------------

Route::group(
    [
        'middleware' => 'api',
        'prefix' => 'productos'
    ],
    function () {
        Route::middleware(['jwt.cookie', 'jwt.auth'])->get('/listar', [ProductoController::class, 'index']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1,6'])->post('/crear', [ProductoController::class, 'store']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1,6'])->put('/editar', [ProductoController::class, 'edit']);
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
        Route::middleware(['jwt.cookie', 'jwt.auth'])->get('/listar', [LoteController::class, 'index']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1,5'])->put('/actualizar/{lote}', [LoteController::class, 'update']);
        Route::middleware(['jwt.cookie', 'jwt.auth'])->get('/{producto}', [LoteController::class, 'lotesxproduct']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:2'])->post('/registerCompra', [LoteController::class, 'registerCompra']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1,5'])->post('/registerEntrada', [LoteController::class, 'registerEntrada']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:2'])->post('/reservar', [LoteController::class, 'reservaLote']);

    }
);

//------------ PAGINAS ---------------

Route::group(
    [
        'middleware' => 'api',
        'prefix' => 'pages'
    ],
    function () {
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1,3'])->post('/register', [PaginaController::class, 'store']);
        Route::get('/show/{page}', [PaginaController::class, 'show']);
    }
);


//------------ STRIPE ---------------

Route::middleware(['jwt.cookie', 'jwt.auth'])->post('/create-payment-intent', [StripeController::class, 'StripePaymentIntent']);

//------------ ENTRADAS ---------------

Route::middleware(['jwt.cookie', 'jwt.auth'])->get('/entrada', [EntradaController::class, 'index']);


//------------ PEDIDOS ---------------

Route::group(
    [
        'middleware' => 'api',
        'prefix' => 'pedidos'
    ],
    function () {
        Route::middleware(['jwt.cookie', 'jwt.auth'])->get('/listar_todos', [PedidosController::class, 'todos']);
        Route::middleware(['jwt.cookie', 'jwt.auth'])->get('/listar', [PedidosController::class, 'index']);
        Route::middleware(['jwt.cookie', 'jwt.auth'])->get('/ver/{id}', [PedidosController::class, 'show']);
        Route::middleware(['jwt.cookie', 'jwt.auth'])->put('/update_pedido/{id}', [PedidosController::class, 'update']);
        Route::middleware(['jwt.cookie', 'jwt.auth'])->put('guardar_pedido', [PedidosController::class, 'storePedidoUsr']);

    }
);
// ------------ ROLES ---------------
Route::group(
    [
        'middleware' => 'api',
        'prefix' => 'roles'
    ],
    function () {
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1'])->get('/listar', [RolesController::class, 'index']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1'])->get('/ver_users_rol', [RolesController::class, 'usersRol']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1'])->delete('/desactivar', [RolesController::class, 'DestroyUserRol']);
        Route::middleware(['jwt.cookie', 'jwt.auth', 'jwt.role:1'])->post('/asignar', [RolesController::class, 'asignarRolUsuario']);

    }
);


// ------------- PRUEBAS ----------------

Route::post('/liberarStock', [LoteController::class, 'LiberarStock']);

Route::post('/send-email', [CorreoController::class, 'sendTestEmail']);
Route::post('/send-repartidor-email', [CorreoController::class, 'RecartidorEmail']);
