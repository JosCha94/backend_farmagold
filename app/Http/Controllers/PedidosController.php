<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PedidosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $userId = auth()->id();
            $result = DB::select(
                'SELECT pedidos.id, pedidos.estado, pedidos.created_at, pedidos.fecha_entrega
             FROM pedidos
             JOIN pedidos_repartidores ON pedidos.id = pedidos_repartidores.id_Pedido
             WHERE pedidos.id_Cliente = ?',
                [$userId]
            );

            // Retornar en formato JSON
            return response()->json([
                'success' => true,
                'data' => $result,
            ], 200);

        } catch (\Exception $e) {
            // Manejo de errores
            return response()->json([
                'code' => $e->getCode(),
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function todos()
    {
        try {
            $userId = auth()->id();
            $result = DB::select(
                'SELECT pedidos.id, pedidos.estado, pedidos.created_at, pedidos.fecha_entrega
             FROM pedidos
             JOIN pedidos_repartidores ON pedidos.id = pedidos_repartidores.id_Pedido',

            );

            // Retornar en formato JSON
            return response()->json([
                'success' => true,
                'data' => $result,
            ], 200);

        } catch (\Exception $e) {
            // Manejo de errores
            return response()->json([
                'code' => $e->getCode(),
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Validar los datos de entrada usando Validator
        $validator = Validator::make(['id' => $id], [
            'id' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        try {
            $result = DB::select(
                'SELECT
    p.nombre AS producto,
    m.nombre AS marca,
    pr.nombre AS presentacion,
    dp.cantidad,
    l.lote,
    l.cantidad AS concentracion,
    l.cantidad_por_presentacion AS cant_x_empaque,
    dp.precio_unitario,
    dp.subtotal,
    pe.precio_total,
    pc.nombre AS presentacion_comercial,
    um.abreviacion AS unidad_medida,
    ff.nombre AS forma_farmaceutica,
    pe.estado
FROM
    pedidos pe
JOIN
    detalle_pedidos dp ON pe.id = dp.id_Pedido
JOIN
    lotes l ON dp.id_Lote = l.id
JOIN
    productos p ON l.id_Producto = p.id
JOIN
    marcas m ON l.id_marca = m.id
JOIN
    presentaciones pr ON l.id_Presentacion = pr.id
LEFT JOIN
    presentaciones_comercial pc ON l.id_presentacion_comercial = pc.id
LEFT JOIN
    formas_farmaceuticas ff ON l.id_forma_farmaceutica = ff.id
JOIN
    unidades_de_medida um ON l.id_unidad_medida = um.id
WHERE
    pe.id = ?;',
                [$id]
            );

            // Retornar en formato JSON
            return response()->json([
                'success' => true,
                'data' => $result,
            ], 200);

        } catch (\Exception $e) {
            // Manejo de errores
            return response()->json([
                'code' => $e->getCode(),
                'message' => $e->getMessage()
            ], 500);
        }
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
        $validator = Validator::make(array_merge($request->all(), ['id' => $id]), [
            'id' => 'required|integer',
            'fecha_entrega' => 'nullable|string|max:45',
            'estado' => 'required|integer',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        try {
            DB::statement('SET @user_id = ?', [auth()->id()]);


            $result = DB::table('pedidos')
                ->where('id', $id)
                ->update([
                    'fecha_entrega' => $request->input('fecha_entrega'),
                    'estado' => $request->input('estado'),
                    'updated_at' => now(),
                ]);



            if ($result) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pedido actualizado correctamente.',
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró el pedido o no hubo cambios.',
                ], 404);
            }
        } catch (\Exception $e) {
            Log::error('Error al editar el pedido', [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
            ]);
            return response()->json([
                'code' => $e->getCode(),
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }


    public function storePedidoUsr(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pedido' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }


        try {
            DB::statement('SET @user_id = ?', [auth()->id()]);
            $id = auth()->id();
            $result = DB::table('users')
                ->where('id', $id)
                ->update([
                    'pedido' => $request->input('pedido'),
                    'updated_at' => now(),
                ]);


            if ($result) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pedido guardado exitosamente.',
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró el pedido o no hubo cambios.',
                ], 404);
            }

        } catch (\Exception $e) {
            Log::error('Error al guardar el pedido', [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
            ]);
            return response()->json([
                'code' => $e->getCode(),
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
