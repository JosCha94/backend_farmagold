<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UnidadMedidaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $presentaciones = DB::table('unidades_de_medida')->select('id', 'nombre', 'abreviacion', 'estado')->get();

            return response()->json([
                'success' => true,
                'data' => $presentaciones,
            ], 200);
        } catch (\Exception $e) {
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
            'presentacion' => 'required|string|max:45',
            'abreviacion' => 'required|string|max:45',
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
            DB::table('unidades_de_medida')->insert([
                'nombre' => $request->input('presentacion'),
                'abreviacion' => $request->input('abreviacion'),
                'created_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Unidad de medida creada exitosamente.'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error al crear la unidad de medida', [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
            ]);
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
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
            'presentacion' => 'required|string|max:45',
            'abreviacion' => 'required|string|max:45',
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
            $result = DB::table('unidades_de_medida')
                ->where('id', $request->input('id'))
                ->update([
                    'nombre' => $request->input('presentacion'),
                    'abreviacion' => $request->input('abreviacion'),
                    'estado' => $request->input('estado'),
                    'updated_at' => now(),
                ]);

            if ($result) {
                return response()->json([
                    'success' => true,
                    'message' => 'Unidad de medida actualizada correctamente.',
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró la unidad de medida o no hubo cambios.',
                ], 404);
            }
        } catch (\Exception $e) {
            Log::error('Error al editar la unidad de medida', [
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
