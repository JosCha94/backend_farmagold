<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Exception;

class LoteService
{
    public function registrarLote(array $productos)
    {
        $resultados = [];

        try {
            // DB::transaction(function () use ($productos, &$resultados) {
            foreach ($productos as $producto) {
                $resultado = DB::select(
                    'CALL SP_RegistroLote(?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [
                        $producto['d_entrada'],
                        $producto['d_producto'],
                        $producto['d_presentacion'],
                        $producto['d_marca'],
                        $producto['d_cantidad'],
                        $producto['d_precio'],
                        $producto['d_lote'],
                        $producto['d_vencimiento'],
                        $producto['d_descripcion']
                    ]
                );

                $resultados[] = $resultado[0]->mensaje;
            }
            // });
        } catch (Exception $e) {
            throw new Exception("Error al registrar el lote: " . $e->getMessage());
        }

        return $resultados;
    }
}
