<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¡Gracias por tu Compra!</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #2a6496;
            font-size: 24px;
            margin-bottom: 20px;
        }
        p {
            margin-bottom: 10px;
        }
        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #777;
            text-align: center;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
        .button {
            display: inline-block;
            background-color: #007bff;
            color: #ffffff !important; /* !important para sobrescribir estilos de cliente de correo */
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 15px;
        }
        .button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>¡Gracias por tu Compra!</h1>

        <p>Hola **{{ $nombre }}**,</p>

        <p>¡Tu pedido **#{{ $pedido_id }}** ha sido procesado exitosamente!</p>

        <p>Adjunto encontrarás la **boleta de tu compra** con todos los detalles de los productos y montos. Te recomendamos guardarla para tu referencia.</p>

        <p>Si tienes alguna pregunta sobre tu pedido, no dudes en contactarnos. Estamos aquí para ayudarte.</p>

        <p>Puedes revisar el estado de tu pedido en cualquier momento iniciando sesión en tu cuenta.</p>

        <p>
            <a href="http://localhost:3000/pedidos" class="button">Ver mi Pedido</a>
        </p>

        <p>Saludos cordiales,</p>
        <p>El Equipo de Farmagold S.A.C.</p>

        <div class="footer">
            <p>&copy; {{ date('Y') }} Farmagold S.A.C. Todos los derechos reservados.</p>
            <p>[Tu Dirección de Contacto o Enlace a Política de Privacidad]</p>
        </div>
    </div>
</body>
</html>
