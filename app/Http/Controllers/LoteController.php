<?php

namespace App\Http\Controllers;
use App\Services\LoteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Mail\RepartidorMail;
use App\Pdf\Boleta;
use App\Mail\CompraMail;
use Illuminate\Support\Facades\Log;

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
                'code' => $e->getCode(),
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
            'descripcion' => 'required|string|max:100',
            'estado' => 'required|integer',
            'precio_venta' => 'required|numeric',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }


        try {
            $lote = DB::table('lotes')
                ->where('id', $request->input('id'))
                ->update([
                    'descripcion' => $request->input('descripcion'),
                    'estado' => $request->input('estado'),
                    'precio_venta' => $request->input('precio_venta'),
                    'updated_at' => now(),
                ]);

            // Retornar en formato JSON
            return response()->json([
                'success' => true,
                'data' => $lote,
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error al editar la lote', [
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




    /**
     * Store a newly created resource in storage.
     */
    protected $loteService;

    public function __construct(LoteService $loteService)
    {
        $this->loteService = $loteService;
    }


    public function lotesxproduct($producto = null)
    {
        if ($producto) {
            try {
                $lotes = DB::select("
                SELECT l.id,
                l.descripcion,
                l.stock,
                l.lote,
                l.vencimiento,
                l.precio_venta,
                l.concentracion,
                l.cantidad_por_presentacion,
                l.id_Presentacion,
                pr.nombre AS presentacion,
                l.id_presentacion_comercial,
                pc.nombre AS presentacion_comercial,
                l.id_unidad_medida,
                um.abreviacion AS unidad_medida,
                l.id_forma_farmaceutica,
                ff.nombre AS forma_farmaceutica,
                l.id_Marca,
                l.estado,
                m.nombre AS Marca,

                       l.stock - IFNULL(SUM(rs.cantidad), 0) AS stock_disponible
                FROM lotes l
                INNER JOIN productos p ON l.id_Producto = p.id
                INNER JOIN marcas m ON  l.id_Marca = m.id
                INNER JOIN presentaciones pr ON l.id_Presentacion = pr.id
                INNER JOIN formas_farmaceuticas ff ON l.id_forma_farmaceutica = ff.id
                INNER JOIN presentaciones_comercial pc ON l.id_presentacion_comercial = pc.id
                INNER JOIN unidades_de_medida um ON l.id_unidad_medida = um.id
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
                Log::error('Error al obtener lotes por producto', [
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
            'lotes.*.presentacion_comercial' => 'nullable|integer',
            'lotes.*.cantidad_presentacion' => 'required|integer',
            'lotes.*.forma_farmaceutica' => 'nullable|integer',
            'lotes.*.unidad_medida' => 'required|integer',
            'lotes.*.concentracion' => 'required|numeric'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $userId = auth()->id();

        try {
            // Llamar al procedimiento almacenado
            $result = DB::select('CALL SP_RegistrarEntradaLotes(?, ?, ?, ?, ?, ?)', [
                $userId,
                1,
                $request->input('proveedor'),
                $request->input('precio'),
                $request->input('url_doc'),
                json_encode($request->input('lotes')),  // Convertir el array de lotes a JSON antes de pasarlo al SP
            ]);

            return response()->json([
                'status' => $result[0]->status,
                'message' => $result[0]->mensaje
            ], $result[0]->status == 1 ? 201 : 400);
        } catch (\Exception $e) {
            Log::error('Error al registrar la entrada de lotes', [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
            ]);
            // Capturar cualquier excepción y devolver un mensaje de error
            return response()->json(['error' => 'Ocurrió un error al registrar la entrada.', 'details' => $e->getMessage()], 500);
        }
    }


    public function registerCompra(Request $request)
    {
        // Validar los datos de entrada
        $validator = Validator::make($request->all(), [
            'lotes' => 'required|array',
            'lotes.*.lote' => 'required|integer',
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

            $maxReintentos = 3;
            $intentos = 0;
            $pedidoExitoso = false;
            $result = null;

            do {
                $intentos++;

                $result = DB::select('CALL SP_RegistrarPedido(?, ?)', [
                    $userId,
                    json_encode($request->input('lotes')),
                ]);

                $pedido_id = $result[0]->pedido_id ?? null;
                $status = $result[0]->status ?? 0;
                $message = $result[0]->mensaje ?? 'Sin mensaje';

                if ($status == 1 && $pedido_id) {
                    $pedidoExitoso = true;
                } else {
                    Log::warning("Intento $intentos fallido en SP_RegistrarPedido: $message");
                }

            } while (!$pedidoExitoso && $intentos < $maxReintentos);

            if (!$pedidoExitoso) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No se pudo registrar el pedido. Intenta nuevamente más tarde.',
                ], 500);
            }

            $pedido_id = $result[0]->pedido_id ?? null;
            $status = $result[0]->status ?? 0;
            $message = $result[0]->mensaje ?? 'Sin mensaje';
            $correo = $result[0]->correo ?? null;
            $cliente = $result[0]->razon_social ?? null;

            // ---------------------------------------------------------------------------------

            // // COMPLETAR CON ENVÍO Y PAGO
            $maxReintentos = 3;
            $intentos = 0;
            $exito = false;

            do {
                $intentos++;

                $result2 = DB::select('CALL SP_CompletarPedidoDatos(?, ?, ?)', [
                    $pedido_id,
                    json_encode($request->input('envio')),
                    json_encode($request->input('pago')),
                ]);

                // MySQL siempre devuelve un array de objetos, así que accedemos al primero
                $response = $result2[0];

                if ($response->status == 1) {
                    $exito = true;
                } else {
                    // Puedes loguear el mensaje o mostrarlo
                    Log::warning("Intento $intentos fallido: {$response->mensaje}");
                }

            } while (!$exito && $intentos < $maxReintentos);

            if (!$exito) {
                // Ya falló 3 veces, puedes manejarlo como error crítico
                return response()->json([
                    'status' => 0,
                    'mensaje' => "No se pudo completar el pedido. Intenta nuevamente más tarde.",
                ], 500);
            }

            $currier_name = $result2[0]->currier_name ?? null;
            $currier_email = $result2[0]->currier_email ?? null;

            // ------------------------------------------------------------------------------------------

            // LIBERAR STOCK
            $maxReintentosLiberar = 3;
            $intentosLiberar = 0;
            $liberacionExitosa = false;
            $result3 = null;

            do {
                $intentosLiberar++;

                $result3 = DB::select('CALL SP_LiberarStock(?, ?, ?)', [
                    $userId,
                    json_encode($request->input('lotes')),
                    1
                ]);

                $status3 = $result3[0]->status ?? 0;
                $liberadoMessage = $result3[0]->mensaje ?? 'Sin mensaje';

                if ($status3 == 1) {
                    $liberacionExitosa = true;
                } else {
                    Log::warning("Intento $intentosLiberar fallido en SP_LiberarStock: $liberadoMessage");
                }

            } while (!$liberacionExitosa && $intentosLiberar < $maxReintentosLiberar);

            if (!$liberacionExitosa) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No se pudo liberar el stock. Intenta nuevamente más tarde.',
                ], 500);
            }

            $liberadoMessage = $result3[0]->mensaje ?? 'Stock liberado';

            // ENVÍO DE CORREO
            if ($currier_email && $currier_name) {
                $data = [
                    'pedido_id' => $pedido_id,
                    'nombre' => $currier_name,
                    'direccion' => $request->envio['direccion'] ?? '',
                    'cliente' => $cliente,
                ];
                \Mail::to($currier_email)->send(new RepartidorMail($data));
            }

            $boleta = new Boleta();
            $pdf = $boleta->generarBoleta($result);
            // --- Contenido del PDF para el adjunto del correo ---
            $pdfContentForAttachment = $pdf->output();
            $pdfContentForAttachment = $pdf->output();
            // --- Datos para el correo electrónico (¡Incluimos la URL aquí!) ---
            $dataForEmail = [
                'nombre' => $cliente,
                'pedido_id' => $pedido_id,
            ];

            $recipientEmail = $correo;
            $attachmentFileName = 'Boleta_Pedido_' . $pedido_id . '.pdf';

            // try {
            \Mail::to($recipientEmail)->send(new CompraMail($dataForEmail, $pdfContentForAttachment, $attachmentFileName));

            return response()->json([
                'message' => 'Compra registrada correctamente.',
                'status' => 'success',
            ], 201);

        } catch (\Exception $e) {
            Log::error('Error al registrar la compra', [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
            ]);
            return response()->json([
                'error' => 'Ocurrió un error al registrar la compra.',
                'details' => $e->getMessage()
            ], 500);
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
                json_encode($request->input('lotes')),  // Convertir el array de lotes a JSON antes de pasarlo al SP
            ]);

            // Obtener el mensaje del resultado

            return response()->json([
                'status' => $result[0]->status,
                'message' => $result[0]->mensaje,
                'monto' => $result[0]->monto ?? 0

            ], $result[0]->status == 1 ? 201 : 400);
        } catch (\Exception $e) {
            Log::error('Error al reservar lotes', [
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

    // ------ NO SE USA ESTA FUNCION PERO SI SE ESA USANDO EL SP --------------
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
                json_encode($request->input('lotes')),
                $request->input('estado')
            ]);

            // Obtener el mensaje del resultado

            return response()->json([
                'status' => $result[0]->status,
                'message' => $result[0]->mensaje
            ], $result[0]->status == 1 ? 201 : 400);

        } catch (\Exception $e) {
            // Capturar cualquier excepción y devolver un mensaje de error
            return response()->json(['error' => 'Ocurrió un error al eliminar el lote.', 'details' => $e->getMessage()], 500);
        }
    }

}
