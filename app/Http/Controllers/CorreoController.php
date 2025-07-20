<?php

namespace App\Http\Controllers;


use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException; // Para manejar errores de validación

class CorreoController extends Controller
{
    public function sendTestEmail(Request $request)
    {
        try {
            // **1. Valida el campo 'to_email' del Request**
            $request->validate([
                'email' => 'required|string|email|max:255',

            ]);
            $data = $request->all();

            // Enviar correo de prueba
            Mail::to($request->input('email'))->send(new ContactMail($data));

            return response()->json([
                'success' => true,
                'message' => 'Correo de prueba enviado exitosamente a Mailtrap!',
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error al enviar correo de prueba', [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id() ?? null,
            ]);
            // Log del error
            return response()->json([
                'message' => 'Ocurrió un error al procesar tu solicitud.',
                'error' => $e->getMessage()
            ], 500);

            // return new JsonResponse([
            //     'success' => false,
            //     'message' => 'Hubo un error al enviar el correo de prueba.',
            //     'error' => $e->getMessage()
            // ], 500);
        }
    }

    public function RecartidorEmail(Request $request)
    {
        try {
            // **1. Valida el campo 'to_email' del Request**
            $request->validate([
                'email' => 'required|string|email|max:255',

            ]);
            $data = $request->all();

            // Enviar correo de prueba
            Mail::to($request->input('email'))->send(new ContactMail($data));

            return response()->json([
                'success' => true,
                'message' => 'Correo de prueba enviado exitosamente a Mailtrap!',
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error al enviar correo de prueba', [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id() ?? null,
            ]);
            // Log del error
            return response()->json([
                'message' => 'Ocurrió un error al procesar tu solicitud.',
                'error' => $e->getMessage()
            ], 500);

        }
    }
}
