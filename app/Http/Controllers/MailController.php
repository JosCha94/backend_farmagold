<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeEmail;
use App\Models\User; // Asegúrate de importar tu modelo User
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException; // Para manejar errores de validación

class MailController extends Controller
{
    /**
     * Registra un nuevo usuario y envía un correo de bienvenida.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        try {
            // 1. Validar los datos de entrada
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8',
            ]);

            // 2. Lógica para registrar al usuario
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password), // Asegúrate de hashear la contraseña
            ]);

            // 3. Enviar el correo de bienvenida
            // Para evitar bloquear la API, es ALTAMENTE recomendado usar colas (queues)
            // Mail::to($user->email)->queue(new WelcomeEmail($user)); // Opción con colas
            Mail::to($user->email)->send(new WelcomeEmail($user)); // Envío síncrono (para pruebas iniciales)

            // 4. Devolver una respuesta JSON exitosa
            return response()->json([
                'message' => '¡Usuario registrado exitosamente y correo de bienvenida enviado!',
                'user' => $user->only('id', 'name', 'email') // Devolver solo datos relevantes del usuario
            ], 201); // Código 201 Created

        } catch (ValidationException $e) {
            // Manejo de errores de validación
            return response()->json([
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422); // Código 422 Unprocessable Entity
        } catch (\Exception $e) {
            // Manejo de otros errores inesperados
            return response()->json([
                'message' => 'Ocurrió un error al procesar tu solicitud.',
                'error' => $e->getMessage()
            ], 500); // Código 500 Internal Server Error
        }
    }

    /**
     * Envía un correo de prueba a un usuario específico (para testing).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendTestEmail(Request $request)
    {
        try {
            // Puedes validar el ID del usuario si lo pasas por la URL o el cuerpo
            $request->validate([
                'user_id' => 'required|integer|exists:users,id',
            ]);

            $user = User::find($request->user_id);

            if ($user) {
                Mail::to($user->email)->send(new WelcomeEmail($user));
                return response()->json([
                    'message' => "Correo de prueba enviado a {$user->email} con éxito. Revisa tu bandeja de entrada de Mailtrap."
                ], 200); // Código 200 OK
            } else {
                return response()->json([
                    'message' => "No se encontró ningún usuario con el ID proporcionado."
                ], 404); // Código 404 Not Found
            }
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Ocurrió un error al enviar el correo de prueba.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
