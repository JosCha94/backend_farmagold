<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\CompraMail;

Route::get('/prueba-pdf', function () {

    $pedido = [
        'pedido_id' => 123,
        'fecha' => now(), // Puedes usar Carbon::now() o now() para la fecha actual
        'total' => 150.75, // Este es el total final

        // --- Nuevos datos para que la boleta sea más completa ---

        // 1. Datos de tu Empresa (Emisor)
        'empresa' => [
            'nombre' => 'Tu Empresa Genérica S.A.C.',
            'ruc' => '20123456789',
            'direccion' => 'Av. Principal 123, Urb. Los Álamos, Arequipa, Perú',
            'telefono' => '+51 987 654 321',
            'email' => 'contacto@tuempresa.com',
            'logo_path' => public_path('images/your-logo.png'), // Asegúrate de tener un logo en public/images
        ],

        // 2. Datos del Cliente (Receptor)
        'cliente' => [
            'nombre' => 'Juan Pérez García',
            'identificacion' => '78945612', // DNI o RUC del cliente
            'direccion_envio' => 'Calle Falsa 123, Urb. Las Flores, Miraflores, Lima, Perú',
            'telefono' => '+51 999 888 777',
            'email' => 'juan.perez@example.com',
        ],

        // 3. Información Adicional del Pedido/Pago/Envío
        'numero_boleta' => 'B001-0000123', // Un número de boleta/factura único
        'subtotal_productos' => 135.00, // Suma de los subtotales de los productos
        'costo_envio' => 15.75, // Si hay costo de envío
        'impuestos' => 10.00, // Si no hay IGV/IVA en este ejemplo, déjalo en 0
        'descuento' => 0.00, // Si no hay descuento, déjalo en 0

        // 'pago' => [
        //     'metodo' => 'Tarjeta de Crédito (VISA)',
        //     'estado' => 'Pagado',
        //     'codigo_transaccion' => 'TXN789XYZ001',
        // ],

        // 'envio' => [
        //     'direccion' => 'Calle Falsa 123, Urb. Las Flores, Miraflores, Lima, Perú', // Repite la dirección si es necesario
        //     'referencia' => 'Frente al parque, casa azul',
        //     'telefono' => '+51 999 888 777',
        //     'metodo_envio' => 'Envío Estándar',
        //     'currier_nombre' => 'Delivery Express S.A.',
        //     'tracking_number' => 'DXP123456789',
        //     'fecha_estimada_entrega' => now()->addDays(3)->format('d/m/Y'),
        // ],
        // --- Fin de nuevos datos ---

        'detalles' => [
            (object) [
                'producto' => 'Paracetamol',
                'marca' => 'Genfar',
                'presentacion' => 'Caja x 10',
                'lote' => 'L12345',
                'cantidad' => 2,
                'precio_unitario' => 25.5,
                'subtotal' => 51.0,
            ],
            (object) [
                'producto' => 'Ibuprofeno',
                'marca' => 'Bayer',
                'presentacion' => 'Blister x 20',
                'lote' => 'L67890',
                'cantidad' => 3,
                'precio_unitario' => 33.25,
                'subtotal' => 99.75,
            ],
            // Puedes añadir más productos de prueba aquí
        ]
    ];

    $pdf = Pdf::loadView('pdf.compra', ['pedido' => $pedido]);
    // Nombre del archivo, usa ID o timestamp para evitar duplicados
    $fileName = 'boletas/boleta_pedido_' . time() . '.pdf';

    Storage::disk('public')->put($fileName, $pdf->output());

    // return 'PDF guardado ';
    // --- Contenido del PDF para el adjunto del correo ---
    $pdfContentForAttachment = $pdf->output();

    // --- Datos para el correo electrónico (¡Incluimos la URL aquí!) ---
    $dataForEmail = [
        'nombre' => 'Cliente Ejemplo',
        'pedido_id' => $pedido['pedido_id'],
        // 'url_boleta_descarga' => $url, // ¡Pasamos la URL pública aquí!
        // 'url_mis_pedidos' => url('/mis-pedidos'), // Si también quieres un enlace a 'mis pedidos'
    ];

    $recipientEmail = 'tu_correo_de_prueba@mailtrap.io'; // ¡IMPORTANTE! Cambia esto por tu buzón de Mailtrap
    $attachmentFileName = 'Boleta_Pedido_' . $pedido['pedido_id'] . '.pdf';

    try {
        Mail::to($recipientEmail)->send(new CompraMail($dataForEmail, $pdfContentForAttachment, $attachmentFileName));
        return 'PDF guardado y correo enviado correctamente a ' . $recipientEmail;
    } catch (\Exception $e) {
        \Log::error('Error al enviar boleta por correo: ' . $e->getMessage());
        return 'Error al enviar el PDF por correo: ' . $e->getMessage();
    }
});
