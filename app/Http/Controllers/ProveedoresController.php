<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProveedoresController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $proveedores = DB::table('proveedores')->select('id', 'ruc', 'razon_social', 'contacto', 'email', 'telefono', 'logo', 'estado')->get();

            return response()->json([
                'success' => true,
                'data' => $proveedores,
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
            'ruc' => 'required|string|max:13',
            'razon_social' => 'required|string|max:200',
            'contacto' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'telefono' => 'required|string|max:15',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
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

            $logoPath = null;
            if ($request->hasFile('logo')) {
                // Subir el archivo al disco 'public' en la carpeta 'logos'
                $logoPath = $request->file('logo')->store('logos', 'public');
            }

            DB::table('proveedores')->insert([
                'ruc' => $request->input('ruc'),
                'razon_social' => $request->input('razon_social'),
                'contacto' => $request->input('contacto'),
                'email' => $request->input('email'),
                'telefono' => $request->input('telefono'),
                'logo' => $logoPath,
                'created_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Proveedor creado exitosamente.'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error al crear el proveedor', [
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
            'contacto' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'telefono' => 'required|string|max:15',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'estado' => 'required|integer|in:0,1',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            DB::statement('SET @user_id = ?', [auth()->id()]);

            $logoPath = null;
            if ($request->hasFile('logo')) {
                // Subir el archivo al disco 'public' en la carpeta 'logos'
                $logoPath = $request->file('logo')->store('logos', 'public');
            }

            $result = DB::table('proveedores')
                ->where('id', $request->input('id'))
                ->update([
                    'contacto' => $request->input('contacto'),
                    'email' => $request->input('email'),
                    'telefono' => $request->input('telefono'),
                    'logo' => $logoPath,
                    'estado' => $request->input('estado'),
                    'updated_at' => now(),
                ]);

            if ($result) {
                return response()->json([
                    'success' => true,
                    'message' => 'Proveedor actualizado correctamente.',
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró el proveedor o no hubo cambios.',
                ], 404);
            }
        } catch (\Exception $e) {
            Log::error('Error al editar el proveedor', [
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
    public function edit2(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
            'contacto' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'telefono' => 'required|string|max:15',
            'estado' => 'required|integer|in:0,1',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            DB::statement('SET @user_id = ?', [auth()->id()]);
            $result = DB::table('proveedores')
                ->where('id', $request->input('id'))
                ->update([
                    'contacto' => $request->input('contacto'),
                    'email' => $request->input('email'),
                    'telefono' => $request->input('telefono'),
                    'estado' => $request->input('estado'),
                    'updated_at' => now(),
                ]);

            if ($result) {
                return response()->json([
                    'success' => true,
                    'message' => 'Proveedor actualizado correctamente.',
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró el proveedor o no hubo cambios.',
                ], 404);
            }
        } catch (\Exception $e) {
            Log::error('Error al editar el proveedor', [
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
