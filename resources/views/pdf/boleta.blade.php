<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Boleta de Compra</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; margin: 0; padding: 20px; }
        .container { width: 100%; max-width: 700px; margin: 0 auto; border: 1px solid #eee; padding: 20px; box-shadow: 0 0 5px rgba(0,0,0,0.1); }
        .header, .footer { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; color: #333; }
        .header img { max-width: 150px; margin-bottom: 10px; }
        .company-info, .customer-info, .order-summary { margin-bottom: 15px; padding: 10px; border: 1px solid #f0f0f0; background-color: #f9f9f9; }
        .company-info p, .customer-info p { margin: 0; }
        h2 { text-align: center; color: #333; margin-top: 20px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; text-transform: uppercase; }
        td.right { text-align: right; }
        .total-section { margin-top: 20px; text-align: right; font-size: 14px; }
        .total-section p { margin: 5px 0; }
        .total-section .grand-total { font-size: 18px; font-weight: bold; color: #000; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="path/to/your/logo.png" alt="Tu Logo Empresa">
            <h1>Boleta de Compra Electrónica</h1>
            <p><strong>Farmagold S.A.C.</strong></p>
            <p>RUC: 20369964632</p>
            <p>Dirección: Nro. a Int. 6, Urb. El Rosario, José Luis Bustamante y Rivero, Arequipa, Perú.</p>
            <p>Teléfono: 054-429383 | Email: ventas@farmagold.com</p>
        </div>

        <hr>

        <div class="order-info">
            <p><strong>Número de Boleta:</strong> {{ $pedido['numero_boleta'] ?? 'N/A' }}</p>
            <p><strong>ID del Pedido:</strong> {{ $pedido['pedido_id'] }}</p>
            <p><strong>Fecha de Emisión:</strong> {{ \Carbon\Carbon::parse($pedido['fecha'])->format('d/m/Y H:i') }}</p>
        </div>

        <div class="customer-info">
            <h3>Datos del Cliente:</h3>
            <p><strong>Nombre:</strong> {{ $pedido['cliente']['nombre'] ?? 'N/A' }}</p>
            <p><strong>DNI/RUC:</strong> {{ $pedido['cliente']['identificacion'] ?? 'N/A' }}</p>
            <p><strong>Dirección de Envío:</strong> {{ $pedido['cliente']['direccion_envio'] ?? 'N/A' }}</p>
            <p><strong>Email:</strong> {{ $pedido['cliente']['email'] ?? 'N/A' }}</p>
        </div>

        <h2>Detalle de Productos</h2>
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Marca</th>
                    <th>Unidad</th>
                    <th>Presentación</th>
                    <th>Lote</th>
                    <th>Cantidad</th>
                    <th class="right">Precio Unitario</th>
                    <th class="right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pedido['detalles'] as $item)
                    <tr>
                        <td>{{ $item->producto }}</td>
                        <td>{{ $item->marca }}</td>
                        <td>
                        <?php if (isset($item->forma_farmaceutica) && isset($item->unidad_medida)) { ?>
                          {{ $item->forma_farmaceutica }} {{ $item->concentracion }} {{ $item->unidad_medida }}
                        <?php } else { ?>
                          {{ $item->presentacion_comercial }} {{ $item->concentracion }} {{ $item->unidad_medida }}
                        <?php } ?>
                        </td>
                        <td>{{ $item->presentacion }} x {{ $item->cant_x_empaque }} {{ $item->presentacion_comercial }}</td>
                        <td>{{ $item->lote }}</td>
                        <td class="right">{{ $item->cantidad }}</td>
                        <td class="right">S/ {{ number_format($item->precio_unitario, 2) }}</td>
                        <td class="right">S/ {{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="6" class="right"><strong>Subtotal:</strong></td>
                    <td class="right">S/ {{ number_format($pedido['subtotal_productos'] ?? $pedido['total'], 2) }}</td>
                </tr>
                @if (isset($pedido['impuestos']) && $pedido['impuestos'] > 0)
                    <tr>
                        <td colspan="6" class="right"><strong>IGV (18%):</strong></td>
                        <td class="right">S/ {{ number_format($pedido['impuestos'], 2) }}</td>
                    </tr>
                @endif
                @if (isset($pedido['descuento']) && $pedido['descuento'] > 0)
                    <tr>
                        <td colspan="6" class="right"><strong>Descuento:</strong></td>
                        <td class="right">- S/ {{ number_format($pedido['descuento'], 2) }}</td>
                    </tr>
                @endif
                <tr>
                    <td colspan="6" class="right grand-total"><strong>TOTAL:</strong></td>
                    <td class="right grand-total">S/ {{ number_format($pedido['total'], 2) }}</td>
                </tr>
            </tfoot>
        </table>
        <div class="footer">
            <p>¡Gracias por tu compra!</p>
            <p>Para cualquier consulta, contáctanos a 054-429383 o ventas@farmagold.com .</p>
            <p>Farmagold S.A.C. &copy; {{ date('Y') }}</p>
        </div>
    </div>
</body>
</html>
