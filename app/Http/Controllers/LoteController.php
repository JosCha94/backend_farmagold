<?php

namespace App\Http\Controllers;
use App\Services\LoteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class LoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    protected $loteService;

    public function __construct(LoteService $loteService)
    {
        $this->loteService = $loteService;
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'productos' => 'required|array',
            'productos.*.d_entrada' => 'required|integer',
            'productos.*.d_producto' => 'required|integer',
            'productos.*.d_presentacion' => 'required|integer',
            'productos.*.d_marca' => 'required|integer',
            'productos.*.d_cantidad' => 'required|integer',
            'productos.*.d_precio' => 'required|numeric',
            'productos.*.d_lote' => 'required|string|max:50',
            'productos.*.d_vencimiento' => 'required|date',
            'productos.*.d_descripcion' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $resultados = $this->loteService->registrarLote($request->productos);
            return response()->json(['message' => 'Productos registrados con éxito', 'resultados' => $resultados], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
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
