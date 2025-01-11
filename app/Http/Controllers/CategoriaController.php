<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
                'success' => false,
                'message' => 'Error al obtener las categorías: ' . $e->getMessage(),
            ], 500);
        }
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

            // Obtener el valor de la categoría
            $categoria = $request->input('categoria');

            // Usar SQL puro para insertar en la base de datos
            DB::insert('INSERT INTO categorias (nombre) VALUES (?)', [$categoria]);

            // Retornar una respuesta exitosa
            return response()->json([
                'success' => true,
                'message' => 'Categoría creada exitosamente',
            ], 201); // 201 significa "Creado"

        } catch (\Exception $e) {
            // Manejo de errores
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la categoría: ' . $e->getMessage(),
            ], 500);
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
