<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException; // ¡DESCOMENTA ESTA LÍNEA!
use Illuminate\Http\Request; // Asegúrate de importar Request también para la firma si la usas


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'jwt.cookie' => \App\Http\Middleware\JwtFromCookie::class,
            'jwt.role' => \App\Http\Middleware\CheckUserRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'No autenticado.',
                    'error' => 'No se ha proporcionado un token de autenticación válido o ha expirado.' // Mensaje más detallado
                ], 401);
            }
        });
    })->create();
