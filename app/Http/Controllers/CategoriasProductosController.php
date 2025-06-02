<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CategoriasProductosController extends Controller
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
            'categoria' => 'required|integer',
            'producto' => 'required|integer',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        $userId = auth()->id();
        $status = null;
        try {
            // Llamar al procedimiento almacenado
            $result = DB::select('CALL SP_AsignarCategoriaProducto(?, ?, ?, ?, ?)', [
                $userId,
                $request->categoria,
                $request->producto,
                1,
                FALSE
            ]);

            // Obtener el mensaje del resultado
            $status = $result[0]->status ?? -1;
            $message = $result[0]->mensaje ?? 'Error desconocido';

            return response()->json([
                'success' => $status === 1,
                'status' => $status,
                'message' => $message,
            ], $status === 1 ? 200 : 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al error la categoríaProducto: ' . $e->getMessage(),
            ], 500);
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $productos = DB::table('categorias_productos')
                ->select('id_Categoria')
                ->where('categorias_productos.id_Producto', $id)->get();

            return response()->json([
                'success' => true,
                'data' => $productos,
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error al obtener productos: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor.',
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'categoria' => 'required|integer',
            'producto' => 'required|integer',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        $userId = auth()->id();
        $status = null; // Initialize $status
        try {
            // Llamar al procedimiento almacenado
            $result = DB::select('CALL SP_BorrarCategoriaProducto(?, ?, ?, ?)', [
                $userId,
                $request->categoria,
                $request->producto,
                1
            ]);

            // Obtener el mensaje del resultado
            $status = $result[0]->status ?? -1;
            $message = $result[0]->mensaje ?? 'Error desconocido';

            return response()->json([
                'success' => $status === 1,
                'status' => $status,
                'message' => $message,
            ], $status === 1 ? 200 : 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la categoría: ' . $e->getMessage(),
            ], 500);
        }
    }
}
