<?php

namespace App\Http\Controllers;
use App\Models\ProductoEntrada;
use App\Models\Entrada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EntradaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'precio_total' => ['required', 'regex:/^\d+(\.\d{1,2})?$/'],
            'url_doc' => 'required|string|url|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        try {
            // $entrada = Entrada::create([
            //     'fk_Proveedor' => $request->fk_proveedor,
            //     'precio_total' => $request->precio_total,
            //     'url_doc' => $request->url_doc,
            // ]);
            // return response()->json(['entrada' => $entrada, 'message' => 'Entrada registrado con éxito'], 201);
            $user = auth()->user();
            return response()->json(['user' => $user, 'message' => 'Nombre actualizado con éxito'], 200);
        } catch (\Exception $e) {
            // Capturar cualquier excepción y devolver un mensaje de error
            return response()->json(['error' => 'Ocurrió un error al registrar la entrada.', 'details' => $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}



// DELIMITER //
// CREATE PROCEDURE sp_registro_entrada_producto(IN d_entrada INT, d_producto INT, d_cantidad INT, d_precio DECIMAL(16,2), d_lote VARCHAR(255), d_marca VARCHAR(45), d_vencimiento DATE)
// BEGIN
// DECLARE error_message VARCHAR(255);
//     DECLARE error_sqlstate VARCHAR(5);
//     DECLARE error_number INT;
//     DECLARE last_inserted_id INT;

//     DECLARE exit HANDLER FOR SQLEXCEPTION
//     BEGIN
//         GET DIAGNOSTICS CONDITION 1
//             error_message = MESSAGE_TEXT,
//             error_sqlstate = RETURNED_SQLSTATE,
//             error_number = MYSQL_ERRNO;

//         ROLLBACK;

//         SELECT CONCAT('Error: ', error_number, ' SQLSTATE: ', error_sqlstate, ' - ', error_message) AS mensaje;
//     END;
// START TRANSACTION;

// INSERT INTO productos_entradas(fk_Entrada, fk_Producto, cantidad, precio_unitario, subtotal, lote, marca, vencimiento, created_at) VALUES (d_entrada, d_producto, d_cantidad, d_precio,d_cantidad*d_precio, d_lote, d_marca, d_vencimiento,NOW());

// SET last_inserted_id = LAST_INSERT_ID();

// INSERT INTO lote_producto(fk_Producto, fk_Producto_Entrada, stock, created_at) VALUES (d_producto,last_inserted_id, d_cantidad, NOW());
// SELECT 'OK' AS mensaje;
//     COMMIT;


// END//
// DELIMITER ;


// CALL sp_registro_entrada_producto(1, 1, 11, 123.45, 'Lote123', 'MarcaX','2024-11-02');

// --------------------------------------------------------------------------


// DELIMITER //
// CREATE PROCEDURE sp_registro_compra_producto(IN d_lote_producto INT, d_pedido INT, d_cantidad INT, d_precio DECIMAL(16,2))
// BEGIN
// DECLARE error_message VARCHAR(255);
//     DECLARE error_sqlstate VARCHAR(5);
//     DECLARE error_number INT;

//     DECLARE exit HANDLER FOR SQLEXCEPTION
//     BEGIN
//         GET DIAGNOSTICS CONDITION 1
//             error_message = MESSAGE_TEXT,
//             error_sqlstate = RETURNED_SQLSTATE,
//             error_number = MYSQL_ERRNO;

//         ROLLBACK;
//         SELECT CONCAT('Error: ', error_number, ' SQLSTATE: ', error_sqlstate, ' - ', error_message) AS mensaje;
//     END;
// START TRANSACTION;

// INSERT INTO detalle_pedidos(fk_Lote_Producto, fk_Pedido, cantidad, precio_unitario, subtotal, created_at) VALUES (d_lote_producto, d_pedido, d_cantidad, d_precio, d_cantidad*d_precio,NOW());

// UPDATE lote_producto SET stock=stock - d_cantidad, updated_at=NOW() WHERE id = d_lote_producto;
//     COMMIT;


// END//
// DELIMITER ;


// CALL sp_registro_compra_producto(1, 25, 11, 13.45);
