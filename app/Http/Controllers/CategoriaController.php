<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        try {
            // Obtener todos los registros de la tabla 'categorias' usando SQL puro
            $categories = DB::select('SELECT * FROM categorias');

            // Retornar en formato JSON
            // return response()->json([
            //     'success' => true,
            //     'data' => $categories,
            // ], 200);
            return response()->json(['data' => $categories,], 200);
        } catch (\Exception $e) {
            // Manejo de errores
            // return response()->json([
            //     'success' => false,
            //     'message' => 'Error al obtener las categorías: ' . $e->getMessage(),
            // ], 500);
            return response()->json(['Error al obtener las categorías: ' . $e->getMessage(),], 500);

        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        try {

            // Validar los datos de entrada usando Validator
            $validator = Validator::make($request->all(), [
                'categoria' => 'required|string|max:45',
            ]);

            // Si la validación falla, devolver errores
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                ], 422);
            }
            $userId = auth()->id();
            // $userId = 1;
            // Llamar al procedimiento almacenado
            $result = DB::select('CALL SP_CrearCategoria(?, ?, ?)', [
                $userId,
                $request->categoria,
                1
            ]);

            // Obtener el mensaje del resultado
            $status = $result[0]->status ?? -1;
            $message = $result[0]->mensaje ?? 'Error desconocido';

            // return response()->json([
            //     'success' => $status === 1,
            //     'status' => $status,
            //     'message' => $message,
            // ], $status === 1 ? 200 : 400);

            return response()->json(['message' => $message], $status);
        } catch (\Exception $e) {
            // Manejo de errores
            return response()->json(['message' => 'Error al crear la categoría: ' . $e->getMessage()], 500);
        }
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id' => 'required|integer',
                'categoria' => 'required|string|max:45',
                'estado' => 'required|integer',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                ], 422);
            }
            $userId = auth()->id();
            // Llamar al procedimiento almacenado
            $result = DB::select('CALL SP_ActualizarCategoria(?,?,?,?,?)', [
                $userId,
                $request->id,
                $request->categoria,
                $request->estado,
                1
            ]);

            // Obtener el mensaje del resultado
            $status = $result[0]->status ?? -1;
            $message = $result[0]->mensaje ?? 'Error desconocido';

            // return response()->json([
            //     'success' => $status === 1,
            //     'status' => $status,
            //     'message' => $message,
            // ], $status === 1 ? 200 : 400);

            return response()->json(['message' => $message], $status);

        } catch (\Exception $e) {
            // return response()->json([
            //     'success' => false,
            //     'message' => 'Error al actualizar la categoría: ' . $e->getMessage(),
            // ], 500);
            return response()->json(['Error al actualizar la categoría: ' . $e->getMessage()], 500);
        }
    }

    // ----------------- CATEGORIAS PRODUCTOS ------------------

    // public function show(string $id)
    // {
    //     try {
    //         $productos = DB::table('categorias_productos')
    //             ->select('id_Categoria')
    //             ->where('categorias_productos.id_Producto', $id)->get();

    //         return response()->json([
    //             'success' => true,
    //             'data' => $productos,
    //         ], 200);
    //     } catch (\Exception $e) {
    //         Log::error('Error al obtener productos: ' . $e->getMessage());

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Error interno del servidor.',
    //         ], 500);
    //     }
    // }
    /**
     * Remove the specified resource from storage.
     */
    // public function destroy(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'categoria' => 'required|integer',
    //         'producto' => 'required|integer',
    //     ]);
    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'errors' => $validator->errors(),
    //         ], 422);
    //     }
    //     $userId = auth()->id();
    //     $status = null; // Initialize $status
    //     try {
    //         // Llamar al procedimiento almacenado
    //         $result = DB::select('CALL SP_BorrarCategoriaProducto(?, ?, ?)', [
    //             $userId,
    //             $request->categoria,
    //             $request->producto,
    //         ]);

    //         // Obtener el mensaje del resultado
    //         $status = $result[0]->status ?? -1;
    //         $message = $result[0]->mensaje ?? 'Error desconocido';

    //         return response()->json([
    //             'success' => $status === 1,
    //             'status' => $status,
    //             'message' => $message,
    //         ], $status === 1 ? 200 : 400);

    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Error al eliminar la categoría: ' . $e->getMessage(),
    //         ], 500);
    //     }
    // }
    /**
     * Show the form for creating a new resource.
     */
    // public function create(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'categoria' => 'required|integer',
    //         'producto' => 'required|integer',
    //     ]);
    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'errors' => $validator->errors(),
    //         ], 422);
    //     }
    //     $userId = auth()->id();
    //     $status = null;
    //     try {
    //         // Llamar al procedimiento almacenado
    //         $result = DB::select('CALL SP_AsignarCategoriaProducto(?, ?, ?)', [
    //             $userId,
    //             $request->categoria,
    //             $request->producto,
    //         ]);

    //         // Obtener el mensaje del resultado
    //         $status = $result[0]->status ?? -1;
    //         $message = $result[0]->mensaje ?? 'Error desconocido';

    //         return response()->json([
    //             'success' => $status === 1,
    //             'status' => $status,
    //             'message' => $message,
    //         ], $status === 1 ? 200 : 400);

    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Error al error la categoríaProducto: ' . $e->getMessage(),
    //         ], 500);
    //     }
    // }
}

