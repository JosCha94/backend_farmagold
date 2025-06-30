<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nuevo Pedido Asignado</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .header {
            background-color: #007bff;
            color: #fff;
            padding: 20px;
            text-align: center;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .content {
            background-color: #ffffff;
            padding: 20px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #6c757d;
        }
        .btn {
            display: inline-block;
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📦 Nuevo Pedido Asignado</h1>
    </div>

    <div class="content">
        <h2>¡Hola {{ $nombre }}!</h2>
        <p>Te informamos que se te ha asignado un nuevo pedido para su entrega.</p>

        <p><strong>Detalles del Pedido:</strong></p>
        <ul>
            <li><strong>N° de Pedido:</strong> {{ $pedido_id }}</li>
            <li><strong>Dirección de Entrega:</strong> {{ $direccion }}</li>
            <li><strong>Cliente:</strong> {{ $cliente }}</li>
            <li><strong>Fecha de Asignación:</strong> {{ date('d/m/Y H:i:s') }}</li>
        </ul>

        <p>Por favor, revisa los detalles en la aplicación para proceder con la entrega.</p>

        <a href="http://localhost:30001/" class="btn">Ver Pedido</a>
    </div>

    <div class="footer">
        <p>Este es un correo automático, por favor no responder. Si tienes dudas, comunícate con el administrador.</p>
    </div>
</body>
</html>
