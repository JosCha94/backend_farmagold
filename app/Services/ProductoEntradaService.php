<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Exception;

class ProductoEntradaService
{
    public function registrarEntradaProductos(array $productos)
    {
        $resultados = [];

        try {
            // DB::transaction(function () use ($productos, &$resultados) {
            foreach ($productos as $producto) {
                $resultado = DB::select(
                    'CALL sp_registro_entrada_producto(?, ?, ?, ?, ?, ?, ?)',
                    [
                        $producto['d_entrada'],
                        $producto['d_producto'],
                        $producto['d_cantidad'],
                        $producto['d_precio'],
                        $producto['d_lote'],
                        $producto['d_marca'],
                        $producto['d_vencimiento']
                    ]
                );

                $resultados[] = $resultado[0]->mensaje;
            }
            // });
        } catch (Exception $e) {
            throw new Exception("Error al registrar los productos: " . $e->getMessage());
        }

        return $resultados;
    }
}
