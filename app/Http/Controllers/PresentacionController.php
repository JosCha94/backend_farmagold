<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PresentacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $presentaciones = DB::table('presentaciones')->select('id', 'nombre', 'estado')->get();

            return response()->json([
                'status' => 1,
                'data' => $presentaciones,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'code' => $e->getCode(),
                'message' => 'Error al listar las presentaciones.',
                'error' => $e->getMessage()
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
                'presentacion' => 'required|string|max:45',
            ]);

            // Si la validación falla, devolver errores
            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'errors' => $validator->errors(),
                ], 422);
            }

            DB::table('presentaciones')->insert([
                'nombre' => $request->presentacion,
                'created_at' => now(),
            ]);

            return response()->json([
                'status' => 1,
                'message' => 'Presentación creada exitosamente.'
            ], 200);

        } catch (\Exception $e) {
            // Manejo de errores
            return response()->json([
                'code' => $e->getCode(),
                'message' => 'Error al crear la presentacion.',
                'error' => $e->getMessage()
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
                'presentacion' => 'required|string|max:45',
                'estado' => 'required|integer',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'stsatus' => 0,
                    'errors' => $validator->errors(),
                ], 422);
            }

            $result = DB::table('presentaciones')
                ->where('id', $request->id)
                ->update([
                    'nombre' => $request->presentacion,
                    'estado' => $request->estado,
                    'updated_at' => now(),
                ]);

            if ($result) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Presentación actualizada correctamente.',
                ], 200);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'No se encontró la presentacion o no hubo cambios.',
                ], 404);
            }
        } catch (\Exception $e) {
            return response()->json([
                'code' => $e->getCode(),
                'message' => 'Error al editar la presentacion.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
