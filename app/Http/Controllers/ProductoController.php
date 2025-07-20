<?php

namespace App\Http\Controllers;
use App\Models\Producto;
use App\Models\ProductoCategoria;

use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $productos = DB::table('productos')
                ->join('categorias_productos', 'productos.id', '=', 'categorias_productos.id_Producto')
                ->select(
                    'productos.id as id',
                    'productos.nombre as nombre',
                    'productos.descripcion as descripcion',
                    'productos.estado as estado',
                    'categorias_productos.id_Categoria as categoria'
                )->get();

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
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validar los datos de entrada usando Validator
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:45',
            'descripcion' => 'required|string|max:255',
            'categoria' => 'required|integer|min:1',
        ]);

        // Si la validación falla, devolver errores
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {

            DB::beginTransaction();

            try {
                // Insertar producto
                $productoId = DB::table('productos')->insertGetId([
                    'nombre' => $request->input('nombre'),
                    'descripcion' => $request->input('descripcion'),
                    'created_at' => now(),
                ]);

                // Insertar relación con categoría
                DB::table('categorias_productos')->insert([
                    'id_Categoria' => $request->input('categoria'),
                    'id_Producto' => $productoId,
                    'created_at' => now(),
                ]);

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }


            return response()->json([
                'success' => true,
                'message' => 'Producto creado correctamente.',
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error al crear el producto', [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
            ]);
            // Manejar errores de la base de datos u otros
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
            'producto' => 'required|string|max:45',
            'descripcion' => 'required|string|max:255',
            'estado' => 'required|integer',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $result = DB::table('productos')
                ->where('id', $request->input('id'))
                ->update([
                    'nombre' => $request->input('producto'),
                    'descripcion' => $request->input('descripcion'),
                    'estado' => $request->input('estado'),
                    'updated_at' => now(),
                ]);

            if ($result) {
                return response()->json([
                    'success' => true,
                    'message' => 'Producto actualizado correctamente.',
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró la producto o no hubo cambios.',
                ], 404);
            }
        } catch (\Exception $e) {
            Log::error('Error al editar el producto', [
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


    public function productsxcategory($categoria = null)
    {
        if ($categoria) {
            try {
                // Obtener todos los usuarios
                $productos = DB::select("
            SELECT productos.*
            FROM productos
            INNER JOIN categorias_productos ON productos.id = categorias_productos.id_Producto
            INNER JOIN categorias ON categorias.id = categorias_productos.id_Categoria
            WHERE categorias.id = ?
        ", [$categoria]);
                // Retornar en formato JSON
                return response()->json([
                    'success' => true,
                    'data' => $productos,
                ], 200);
            } catch (\Exception $e) {

                // Manejo de errores
                return response()->json([
                    'code' => $e->getCode(),
                    'message' => $e->getMessage()
                ], 500);
            }
        } else {

        }
    }

}
