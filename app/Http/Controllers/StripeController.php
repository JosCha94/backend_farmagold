<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Illuminate\Support\Facades\Log;

class StripeController extends Controller
{
    public function StripePaymentIntent(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $amount = $request->input('amount');

        try {
            $paymentIntent = PaymentIntent::create([
                'amount' => $amount,
                'currency' => 'usd',
                'automatic_payment_methods' => ['enabled' => true],
            ]);

            return response()->json([
                'clientSecret' => $paymentIntent->client_secret,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}




// Tarjetas de prueba
// Stripe proporciona números de tarjeta de prueba. El más común es:

// Número: 4242 4242 4242 4242

// Mes/Año: cualquier futuro válido (por ejemplo 12/30)

// CVC: cualquier valor de 3 dígitos (123)

// ZIP/Código postal: opcional (12345)

// También puedes simular diferentes situaciones:

// Tipo de prueba	Número de tarjeta
// Pago exitoso	4242 4242 4242 4242
// Tarjeta rechazada	4000 0000 0000 9995
// Autenticación 3D Secure requerida	4000 0025 0000 3155
// Fondos insuficientes	4000 0000 0000 9995
// Tarjeta expirada	4000 0000 0000 0069
