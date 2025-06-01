<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\UserRol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Exceptions\JWTException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;

// php artisan make:controller NombreDelControlador --resource

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function storeUser(Request $request)
    {
        try {
            // Validar los datos de entrada
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8',
                'rol' => 'required|integer',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            // Llamar al procedimiento almacenado
            $result = DB::select('CALL SP_CrearUsuario(?, ?, ?, ?, ?, ?, ?, ?)', [
                $request->name,
                $request->email,
                bcrypt($request->password), // Encriptar contraseña
                $request->rol,
                null,
                null,
                null,
                null,
            ]);

            // Obtener el mensaje del resultado
            $message = $result[0]->mensaje;

            return response()->json([

                'message' => $message
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeClient(Request $request)
    {
        try {
            // Validar los datos de entrada
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255|regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/',
                'email' => 'required|string|email|max:255',
                'password' => 'required|string|min:8',
                'ruc' => 'required|numeric|digits:11',
                'razon_social' => 'required|string|max:45|regex:/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ.,\-\s]+$/',
                'nombre_comercial' => 'required|string|max:45|regex:/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ.,\-\s]+$/',
                'direccion' => 'required|string|max:255|regex:/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ.,\-\s]+$/',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            // Llamar al procedimiento almacenado
            $result = DB::select('CALL SP_CrearUsuario(?, ?, ?, ?, ?, ?, ?, ?)', [
                $request->name,
                $request->email,
                bcrypt($request->password), // Encriptar contraseña
                2,
                $request->nombre_comercial,
                $request->ruc,
                $request->razon_social,
                $request->direccion,
            ]);

            // Obtener el mensaje del resultado
            $message = $result[0]->mensaje;

            return response()->json([
                'status' => $result[0]->status,
                'message' => $result[0]->mensaje
            ], $result[0]->status == 1 ? 201 : 400);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        try {
            $userId = auth()->id();
            $result = DB::select('
                SELECT users.name, users.email, users.estado, roles.rol
                FROM users
                INNER JOIN usuarios_roles ON users.id = usuarios_roles.id_Usuario
                INNER JOIN roles ON usuarios_roles.id_Rol = roles.id
                WHERE users.id = ?
            ', [$userId]);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $userId = auth()->id();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        // Validar el nuevo nombre
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'estado' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // Obtener el usuario autenticado
            $user = auth()->user();

            // Actualizar el nombre del usuario
            $user->name = $request->name;
            $user->estado = $request->estado;

            $user->save();

            return response()->json(['user' => $user, 'message' => 'Nombre actualizado con éxito'], 200);

        } catch (JWTException $exception) {
            return response()->json(['message' => 'Error de autenticación'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        try {
            // Obtener el usuario autenticado
            $user = auth()->user();

            if ($user->estado === 0) {
                return response()->json(['message' => 'El usuario ya está desactivado'], 400);
            }

            // Actualizar el estado del usuario
            $user->estado = 0;

            $user->save();

            return response()->json(['user' => $user, 'message' => 'User desactivado con éxito'], 200);

        } catch (JWTException $exception) {
            return response()->json(['message' => 'Error de autenticación'], 500);
        }
    }

    public function loginUser(Request $request)
    {
        try {
            // Validar los datos de entrada
            $credentials = $request->only(['email', 'password']);

            if (empty($credentials['email']) || empty($credentials['password'])) {
                return response()->json(['message' => 'Email and password are required'], 400);
            }

            $email = $credentials['email'];
            $password = $credentials['password'];
            $rol_id = 1; // ID del rol "cliente"

            // Llamar al procedimiento almacenado para obtener el usuario
            $user = DB::select('CALL SP_GetUserAutorizado(?, ?)', [$email, $rol_id]);

            // Verificar si se encontró un usuario
            if (empty($user)) {
                return response()->json(['message' => 'Unauthorized or invalid credentials'], 401);
            }

            $user = $user[0]; // Tomar el primer (y único) resultado del SP

            // Comparar la contraseña proporcionada con el hash almacenado
            if (!Hash::check($password, $user->password)) {
                return response()->json(['message' => 'Unauthorized or invalid credentials'], 401);
            }

            // Generar el token JWT
            if (!$token = auth('api')->login(User::find($user->id))) {
                return response()->json(['message' => 'Unable to generate token'], 500);
            }

            $cookie = cookie(

                'mi_cookie',
                $token,
                config('jwt.ttl'), // minutos
                '/',
                'localhost', // Dominio
                config('app.env') === 'production',     // true en producción, false en desarrollo si no usas HTTPS
                true,         // HttpOnly
                false,
                'Lax'// Default a Lax para mayor seguridad, ver CORS abajo para compatibilidad
            );

            // Retornar la respuesta con la cookie
            return response()->json([
                'message' => 'Login successful',
                'user' => [
                    'name' => $user->name,
                    'email' => $user->email,
                ]
            ])->withCookie($cookie);

        } catch (\Exception $e) {
            // Manejo de errores y excepciones
            return response()->json([
                'message' => 'An error occurred during login',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function loginClient(Request $request)
    {
        try {
            // Validar los datos de entrada
            $credentials = $request->only(['email', 'password']);

            if (empty($credentials['email']) || empty($credentials['password'])) {
                return response()->json(['message' => 'Email and password are required'], 400);
            }

            $email = $credentials['email'];
            $password = $credentials['password'];
            $rol_id = 2; // ID del rol "cliente"

            // Llamar al procedimiento almacenado para obtener el usuario
            $user = DB::select('CALL SP_GetUserAutorizado(?, ?)', [$email, $rol_id]);

            // Verificar si se encontró un usuario
            if (empty($user)) {
                return response()->json(['message' => 'Unauthorized or invalid credentials'], 401);
            }

            $user = $user[0]; // Tomar el primer (y único) resultado del SP

            // Comparar la contraseña proporcionada con el hash almacenado
            if (!Hash::check($password, $user->password)) {
                return response()->json(['message' => 'Unauthorized or invalid credentials'], 401);
            }

            // Generar el token JWT
            if (!$token = auth('api')->login(User::find($user->id))) {
                return response()->json(['message' => 'Unable to generate token'], 500);
            }

            $cookie = cookie(

                'mi_cookie',
                $token,
                config('jwt.ttl'), // minutos
                '/',
                'localhost', // Dominio
                config('app.env') === 'production',     // true en producción, false en desarrollo si no usas HTTPS
                true,         // HttpOnly
                false,
                'Lax'// Default a Lax para mayor seguridad, ver CORS abajo para compatibilidad
            );

            // Retornar la respuesta con la cookie
            return response()->json([
                'message' => 'Login successful',
                'user' => [
                    'name' => $user->name,
                    'email' => $user->email,
                ]
            ])->withCookie($cookie);

        } catch (\Exception $e) {
            // Manejo de errores y excepciones
            return response()->json([
                'message' => 'An error occurred during login',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        try {
            // Invalidar el token actual
            auth()->invalidate(true);

            // Eliminar la cookie con el JWT
            $cookie = Cookie::forget('mi_cookie');

            return response()->json(['message' => 'Logout correcto'], 200)->withCookie($cookie);

        } catch (JWTException $exception) {
            return response()->json([
                'message' => 'Error al cerrar sesión',
                'error' => $exception->getMessage() // Devuelve el mensaje del error (útil para debug)
            ], 500);
        }
    }

}


// php artisan serve --host=localhost
