<?php
return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |<!-- php artisan config:publish cors -->
    */

    'paths' => ['api/*'],                  // Rutas afectadas por CORS (por ejemplo rutas de API)
    // 'paths' => ['api/*', 'sanctum/csrf-cookie'], // Asegúrate de que tus rutas API estén cubiertas
    'allowed_methods' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
    'allowed_origins' => ['http://localhost:3000', 'http://localhost:3001'],  // Orígenes permitidos (dominio y puerto exactos)
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['Content-Type', 'Authorization', 'X-Requested-With'],
    'exposed_headers' => [],
    'max_age' => 0,
    // 'supports_credentials' => false,      // No se usan cookies (JWT en localStorage)
    'supports_credentials' => true,      // No se usan cookies (JWT en localStorage)
];
