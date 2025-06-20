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
                'status' => 1,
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

        try {

            // Validar los datos de entrada usando Validator
            $validator = Validator::make($request->all(), [
                'categoria' => 'required|string|max:45',
            ]);

            // Si la validación falla, devolver errores
            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'errors' => $validator->errors(),
                ], 422);
            }


            DB::table('categorias')->insert([
                'nombre' => $request->categoria,
                'created_at' => now(),
            ]);

            // Retornar respuesta exitosa
            return response()->json([
                'status' => 1,
                'message' => 'Categoría creada exitosamente.'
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
                    'status' => 0,
                    'errors' => $validator->errors(),
                ], 422);
            }

            $result = DB::table('categorias')
                ->where('id', $request->id)
                ->update([
                    'nombre' => $request->categoria,
                    'estado' => $request->estado,
                    'updated_at' => now(),
                ]);



            if ($result) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Categoría actualizada correctamente.',
                ], 200);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'No se encontró la categoría o no hubo cambios.',
                ], 404);
            }
        } catch (\Exception $e) {
            return response()->json([
                'code' => $e->getCode(),
                'message' => $e->getMessage()
            ], 500);
        }
    }
}

