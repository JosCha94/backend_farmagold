<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\ProductoEntradaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductoEntradaController extends Controller
{
    protected $productoEntradaService;

    public function __construct(ProductoEntradaService $productoEntradaService)
    {
        $this->productoEntradaService = $productoEntradaService;
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'productos' => 'required|array',
            'productos.*.d_entrada' => 'required|integer',
            'productos.*.d_producto' => 'required|integer',
            'productos.*.d_cantidad' => 'required|integer',
            'productos.*.d_precio' => 'required|numeric',
            'productos.*.d_lote' => 'required|string|max:255',
            'productos.*.d_marca' => 'required|string|max:45',
            'productos.*.d_vencimiento' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $resultados = $this->productoEntradaService->registrarEntradaProductos($request->productos);
            return response()->json(['message' => 'Productos registrados con éxito', 'resultados' => $resultados], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
