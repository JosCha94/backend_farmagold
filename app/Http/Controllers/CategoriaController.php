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
            return response()->json([
                'success' => true,
                'data' => $categories,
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


        try {
            DB::statement('SET @user_id = ?', [auth()->id()]);
            DB::table('categorias')->insert([
                'nombre' => $request->input('categoria'),
                'created_at' => now(),
            ]);

            // Retornar respuesta exitosa
            return response()->json([
                'success' => true,
                'message' => 'Categoría creada exitosamente.'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error al crear la categoría', [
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
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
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

        try {
            DB::statement('SET @user_id = ?', [auth()->id()]);
            $result = DB::table('categorias')
                ->where('id', $request->input('id'))
                ->update([
                    'nombre' => $request->input('categoria'),
                    'estado' => $request->input('estado'),
                    'updated_at' => now(),
                ]);



            if ($result) {
                return response()->json([
                    'success' => true,
                    'message' => 'Categoría actualizada correctamente.',
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró la categoría o no hubo cambios.',
                ], 404);
            }
        } catch (\Exception $e) {
            Log::error('Error al editar la categoría', [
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

