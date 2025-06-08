<?php

namespace App\Http\Middleware;


use Closure;
use Illuminate\Http\Request;
// use Log;

class JwtFromCookie
{
    public function handle(Request $request, Closure $next)
    {
        $sessionId = $request->cookie('mi_cookie');

        if (!$request->bearerToken() && $request->hasCookie('mi_cookie')) {
            $token = $request->cookie('mi_cookie');
            $request->headers->set('Authorization', 'Bearer ' . $token);
            // Log::info('Token inyectado en Authorization header desde cookie.');
        } else {
            // Log::info('No se encontró cookie o ya hay Authorization header.');
            return response()->json([
                'message' => 'No autenticado.',
                'error' => 'No se ha proporcionado un token de autenticación válido (cookie ausente).'
            ], 401);
        }


        return $next($request);
    }
}
