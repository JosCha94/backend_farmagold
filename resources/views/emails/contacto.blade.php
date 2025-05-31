<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Correo de Prueba</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #f8f9fa;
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
    </style>
</head>
<body>
    <div class="header">
        <h1>🚀 Correo de Prueba</h1>
    </div>

    <div class="content">
        <h2>¡Hola!</h2>
        <p>Este es un correo de prueba enviado desde Laravel usando Mailtrap.</p>

        <p><strong>Detalles del envío:</strong></p>
        <ul>
            <li>Fecha: {{ date('d/m/Y H:i:s') }}</li>
            <li>Aplicación: {{ config('app.name') }}</li>
            <li>Entorno: {{ config('app.env') }}</li>
        </ul>

        <p>Si recibes este correo, significa que la configuración de Mailtrap está funcionando correctamente.</p>
        <p><strong>Nombre:</strong> {{ $nombre }}</p>
    </div>

    <div class="footer">
        <p>Este es un correo automático, por favor no responder.</p>
    </div>
</body>
</html>
