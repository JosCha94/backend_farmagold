<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CategoriasProductosController extends Controller
{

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

        try {

            DB::table('categorias_productos')->insert([
                'id_Categoria' => $request->input('categoria'),
                'id_Producto' => $request->input('producto'),
                'created_at' => now()
            ]);


            return response()->json([
                'success' => true,
                'message' => 'Categoría asignada correctamente.',
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error al crear la categoríaProducto', [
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
            return response()->json([
                'code' => $e->getCode(),
                'message' => $e->getMessage()
            ], 500);
        }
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

        try {
            DB::table('categorias_productos')
                ->where('id_Categoria', $request->input('categoria'))
                ->where('id_Producto', $request->input('producto'))
                ->delete();

            return response()->json([
                'success' => true,
                'message' => 'Categoría eliminada exitosamente.'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error al eliminar la categoríaProducto', [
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
