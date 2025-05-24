<!DOCTYPE html>
<html>
<head>
    <title>Bienvenido</title>
</head>
<body>
    <h1>¡Hola, {{ $user->name }}!</h1>
    <p>Gracias por registrarte en nuestra aplicación.</p>
    <p>Estamos emocionados de tenerte con nosotros.</p>
    <p>Saludos cordiales,</p>
    <p>El equipo de {{ config('app.name') }}</p>
</body>
</html>
