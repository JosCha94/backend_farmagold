<?php

namespace App\Http\Controllers;
use App\Services\LoteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
class LoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $categories = DB::select('SELECT * FROM lotes');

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
    protected $loteService;

    public function __construct(LoteService $loteService)
    {
        $this->loteService = $loteService;
    }
    public function store(Request $request)
    {
        // $validator = Validator::make($request->all(), [
        //     'productos' => 'required|array',
        //     'productos.*.d_entrada' => 'required|integer',
        //     'productos.*.d_producto' => 'required|integer',
        //     'productos.*.d_presentacion' => 'required|integer',
        //     'productos.*.d_marca' => 'required|integer',
        //     'productos.*.d_cantidad' => 'required|integer',
        //     'productos.*.d_precio' => 'required|numeric',
        //     'productos.*.d_lote' => 'required|string|max:50',
        //     'productos.*.d_vencimiento' => 'required|date',
        //     'productos.*.d_descripcion' => 'required|string|max:100',
        // ]);

        // if ($validator->fails()) {
        //     return response()->json(['errors' => $validator->errors()], 422);
        // }

        // try {
        //     $resultados = $this->loteService->registrarLote($request->productos);
        //     return response()->json(['message' => 'Productos registrados con éxito', 'resultados' => $resultados], 201);
        // } catch (\Exception $e) {
        //     return response()->json(['error' => $e->getMessage()], 500);
        // }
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


    public function registerEntradaLote(Request $request)
    {
        // Validar los datos de entrada
        $validator = Validator::make($request->all(), [
            'proveedor' => 'required|integer',
            'precio' => 'required|numeric',  // Cambié a 'numeric' para permitir decimales
            'url_doc' => 'required|string|url|max:255',
            'lotes' => 'required|array',  // Cambié la validación a 'array'
            'lotes.*.producto' => 'required|integer',  // Validación para cada propiedad dentro de los objetos en el array
            'lotes.*.presentacion' => 'required|integer',
            'lotes.*.marca' => 'required|integer',
            'lotes.*.cantidad' => 'required|integer',
            'lotes.*.precio_unitario' => 'required|numeric',
            'lotes.*.lote' => 'required|string|max:50',
            'lotes.*.vencimiento' => 'required|date',
            'lotes.*.descripcion' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $userId = auth()->id();

        try {
            // Llamar al procedimiento almacenado
            $result = DB::select('CALL SP_RegistrarEntradaLotes(?, ?, ?, ?, ?)', [
                $userId,
                $request->proveedor,
                $request->precio,
                $request->url_doc,
                json_encode($request->lotes),  // Convertir el array de lotes a JSON antes de pasarlo al SP
            ]);

            // Obtener el mensaje del resultado
            $message = $result[0]->mensaje;

            return response()->json([
                'message' => $message
            ], 201);

        } catch (\Exception $e) {
            // Capturar cualquier excepción y devolver un mensaje de error
            return response()->json(['error' => 'Ocurrió un error al registrar la entrada.', 'details' => $e->getMessage()], 500);
        }
    }


    public function registerCompraLote(Request $request)
    {
        // Validar los datos de entrada
        $validator = Validator::make($request->all(), [
            'lotes' => 'required|array',  // Cambié la validación a 'array'
            'lotes.*.lote' => 'required|integer',  // Validación para cada propiedad dentro de los objetos en el array
            'lotes.*.cantidad' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $userId = auth()->id();
        try {
            // Llamar al procedimiento almacenado
            $result = DB::select('CALL SP_RegistroCompraLote(?, ?)', [
                $userId,
                json_encode($request->lotes),  // Convertir el array de lotes a JSON antes de pasarlo al SP
            ]);

            // Obtener el mensaje del resultado
            $message = $result[0]->mensaje;

            return response()->json([
                'message' => $message,
                'status' => 'success'
            ], 201);

        } catch (\Exception $e) {
            // Capturar cualquier excepción y devolver un mensaje de error
            return response()->json(['error' => 'Ocurrió un error al registrar la compra.', 'details' => $e->getMessage()], 500);
        }
    }

}
