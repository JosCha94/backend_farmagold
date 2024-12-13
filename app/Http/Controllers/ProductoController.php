<?php

namespace App\Http\Controllers;
use App\Models\Producto;
use App\Models\ProductoCategoria;

use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function productsxcategory($categoria = null)
    {
        if ($categoria) {
            try {
                // Obtener todos los usuarios
                $productos = DB::select("
            SELECT productos.*
            FROM productos
            INNER JOIN categoria_producto ON productos.id = categoria_producto.fk_producto
            INNER JOIN categorias ON categorias.id = categoria_producto.fk_categoria
            WHERE categorias.nombre = ?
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
                    SELECT lotes.id, lotes.stock, lotes.precio, lotes.url_imagen, productos_entradas.vencimiento, productos_entradas.marca
                    FROM lotes
                    LEFT JOIN productos_entradas ON lotes.fk_Producto_Entrada = productos_entradas.id
                    WHERE lotes.fk_producto = ?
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
        // Validar los datos de entrada
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:45',
            'fk_presentacion' => 'required|integer',
            'descripcion' => 'nullable|string|max:255|unique:usuarios',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // Intentar crear el nuevo producto en la tabla
            $producto = Producto::create([
                'nombre' => $request->nombre,
                'fk_Presentacion' => $request->fk_presentacion,
                'descripcion' => $request->descripcion,
            ]);

            return response()->json(['producto' => $producto, 'message' => 'Producto registrado con éxito'], 201);
        } catch (\Exception $e) {
            // Capturar cualquier excepción y devolver un mensaje de error
            return response()->json(['error' => 'Ocurrió un error al registrar el producto.', 'details' => $e->getMessage()], 500);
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
