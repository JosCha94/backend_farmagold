<?php

namespace App\Pdf;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Boleta
{
    public function generarBoleta($detalles)
    {

        if (empty($detalles)) {
            throw new \Exception('Pedido no encontrado.');
        }

        $detalle = $detalles[0];

        $pedido = [
            'numero_boleta' => 'B001-0000123',
            'pedido_id' => $detalle->pedido_id,
            'fecha' => $detalle->created_at,
            'total' => $detalle->precio_total,
            'subtotal_productos' => $detalle->precio_total / 1.18,
            'impuestos' => $detalle->precio_total - ($detalle->precio_total / 1.18),
            'detalles' => $detalles,
            'cliente' => [
                'nombre' => $detalle->razon_social,
                'identificacion' => $detalle->ruc,
                'direccion_envio' => $detalle->direccion,
                'email' => $detalle->correo,
            ],
        ];

        $pdf = Pdf::loadView('pdf.boleta', compact('pedido'));

        $fileName = 'boletas/boleta_pedido_' . $detalles[0]->pedido_id . '.pdf';

        Storage::disk('boletas_disk')->put($fileName, $pdf->output());

        return $pdf;

    }
}
