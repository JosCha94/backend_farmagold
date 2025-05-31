<?php

namespace App\Http\Controllers;
use App\Services\LoteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Mail\ContactMail;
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
        //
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


    public function lotesxproduct($producto = null)
    {
        if ($producto) {
            try {
                // Obtener los lotes para el producto específico
                // $lotes = DB::select("
                //     SELECT lotes.*
                //     FROM lotes
                //     INNER JOIN productos ON lotes.id_Producto = productos.id
                //     WHERE productos.id  = ?
                // ", [$producto]);

                $lotes = DB::select("
                SELECT l.id,
                l.descripcion,
                l.stock,
                l.vencimiento,
                l.precio_venta,
                l.id_Presentacion,
                l.id_Marca,
                       l.stock - IFNULL(SUM(rs.cantidad), 0) AS stock_disponible
                FROM lotes l
                INNER JOIN productos p ON l.id_Producto = p.id
                LEFT JOIN
                    reservas_stock rs
                    ON rs.id_lote = l.id
                    AND rs.estado = 'pendiente'
                WHERE
                    p.id  = ?
                GROUP BY
                    l.id;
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


    public function registerEntrada(Request $request)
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


    public function registerCompra(Request $request)
    {
        // Validar los datos de entrada
        $validator = Validator::make($request->all(), [
            'lotes' => 'required|array',  // Cambié la validación a 'array'
            'lotes.*.lote' => 'required|integer',  // Validación para cada propiedad dentro de los objetos en el array
            'lotes.*.cantidad' => 'required|integer',
            'envio' => 'required|array',
            'envio.direccion' => 'required|string|max:255|regex:/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ.,\-\s]+$/',
            'envio.referencia' => 'required|string|max:255|regex:/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ.,\-\s]+$/',
            'envio.telefono' => 'required|string|max:20|regex:/^[0-9\-]+$/',
            'pago' => 'required|array',
            'pago.metodo' => 'required|string|max:255',
            'pago.monto' => 'required|numeric',
            'pago.estado' => 'required|string|max:45',
            'pago.codigo_transaccion' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $userId = auth()->id();
        try {
            // Llamar al procedimiento almacenado
            $result = DB::select('CALL SP_RegistroCompraLote(?, ?, ?, ?)', [
                $userId,
                json_encode($request->lotes),  // Convertir el array de lotes a JSON antes de pasarlo al SP
                json_encode($request->envio),
                json_encode($request->pago),
            ]);

            // Obtener el mensaje del resultado
            $message = $result[0]->mensaje;
            $status = $result[0]->status;

            // Solo envía el correo si status es 1 (éxito)
            if ($status == 1) {
                $data = [
                    "email" => $result[0]->currier_email,
                    "nombre" => $result[0]->currier_name
                ];

                \Mail::to($result[0]->currier_email)->send(new ContactMail($data));
            }

            return response()->json([
                'message' => $message,
                'status' => 'success'
            ], 201);

        } catch (\Exception $e) {
            // Capturar cualquier excepción y devolver un mensaje de error
            return response()->json(['error' => 'Ocurrió un error al registrar la compra.', 'details' => $e->getMessage()], 500);
        }
    }

    public function reservaLote(Request $request)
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
            $result = DB::select('CALL SP_ReservarLotes(?, ?)', [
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
    public function LiberarStock(Request $request)
    {
        // Validar los datos de entrada
        $validator = Validator::make($request->all(), [
            'lotes' => 'required|array',  // Cambié la validación a 'array'
            'lotes.*.lote' => 'required|integer',  // Validación para cada propiedad dentro de los objetos en el array
            'lotes.*.cantidad' => 'required|integer',
            'estado' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $userId = auth()->id();
        try {
            // Llamar al procedimiento almacenado
            $result = DB::select('CALL SP_LiberarStock(?, ?, ?)', [
                $userId,
                json_encode($request->lotes),
                $request->estado
            ]);

            // Obtener el mensaje del resultado
            $message = $result[0]->mensaje;

            return response()->json([
                'message' => $message,
                'status' => 'success'
            ], 201);

        } catch (\Exception $e) {
            // Capturar cualquier excepción y devolver un mensaje de error
            return response()->json(['error' => 'Ocurrió un error al eliminar el lote.', 'details' => $e->getMessage()], 500);
        }
    }

}
