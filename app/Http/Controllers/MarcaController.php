<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MarcaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $marcas = DB::table('marcas')->select('id', 'nombre', 'estado')->get();

            return response()->json([
                'success' => true,
                'data' => $marcas,
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error al obtener marcas: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor.',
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
                'marca' => 'required|string|max:45',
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
            $result = DB::select('CALL SP_CrearMarca(?, ?, ?)', [
                $userId,
                $request->marca,
                1
            ]);

            // Obtener el mensaje del resultado
            $status = $result[0]->status ?? -1;
            $message = $result[0]->mensaje ?? 'Error desconocido';

            return response()->json([
                'success' => true,
                'status' => $status,
                'message' => $message,
            ], $status === 1 ? 200 : 400);

        } catch (\Exception $e) {
            // Manejo de errores
            return response()->json([
                'success' => false,
                'status' => $status,
                'message' => 'Error al crear la marca: ' . $e->getMessage(),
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
                    'success' => false,
                    'errors' => $validator->errors(),
                ], 422);
            }
            $userId = auth()->id();
            // Llamar al procedimiento almacenado
            $result = DB::select('CALL SP_ActualizarPresentacion(?,?,?,?,?)', [
                $userId,
                $request->id,
                $request->presentacion,
                $request->estado,
                1
            ]);

            // Obtener el mensaje del resultado
            $status = $result[0]->status ?? -1;
            $message = $result[0]->mensaje ?? 'Error desconocido';

            return response()->json([
                'success' => true,
                'status' => $status,
                'message' => $message,
            ], $status === 1 ? 200 : 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la categoría: ' . $e->getMessage(),
            ], 500);
        }
    }
}
