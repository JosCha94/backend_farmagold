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
            Log::error('Error al obtener productos: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor.',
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
        try {
            // Validar los datos de entrada usando Validator
            $validator = Validator::make($request->all(), [
                'nombre' => 'required|string|max:45',
                'descripcion' => 'required|string|max:255',
                'categoria' => 'required|integer',
            ]);

            // Si la validación falla, devolver errores
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                ], 422);
            }

            $userId = auth()->id();
            // Llamar al procedimiento almacenado
            $result = DB::select('CALL SP_CrearProductoConCategoria(?, ?, ?, ?)', [
                $userId,
                $request->nombre,
                $request->descripcion,
                $request->categoria,
            ]);

            // Obtener el mensaje del resultado
            $message = $result[0]->mensaje;

            return response()->json([

                'message' => $message
            ], 201);

        } catch (\Exception $e) {
            // Manejar errores de la base de datos u otros
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar el producto.',
                'details' => $e->getMessage(),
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
    public function edit(Request $request)
    {
        try {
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
            $userId = auth()->id();
            // Llamar al procedimiento almacenado
            $result = DB::select('CALL SP_ActualizarProducto(?,?,?,?,?)', [
                $userId,
                $request->id,
                $request->producto,
                $request->descripcion,
                $request->estado,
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
                'message' => 'Error al actualizar la categoría: ' . $e->getMessage(),
            ], 500);
        }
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
                    'success' => false,
                    'message' => 'Error al obtener los usuarios: ' . $e->getMessage(),
                ], 500);
            }
        } else {

        }
    }

    public function lotesxproduct($producto = null)
    {
        if ($producto) {
            try {
                // Obtener los lotes para el producto específico
                $lotes = DB::select("
                    SELECT lotes.*
                    FROM lotes
                    INNER JOIN productos ON lotes.id_Producto = productos.id
                    WHERE productos.id  = ?
                ", [$producto]);

                // Retornar en formato JSON
                return response()->json([
                    'success' => true,
                    'data' => $lotes,
                ], 200);
            } catch (\Exception $e) {
                // Manejo de errores
                return response()->json([
                    'success' => false,
                    'message' => 'Error al obtener los lotes: ' . $e->getMessage(),
                ], 500);
            }
        } else {
            // Si no se proporciona un producto, se podría retornar un error
            return response()->json([
                'success' => false,
                'message' => 'Producto no proporcionado.',
            ], 400);
        }
    }

}
