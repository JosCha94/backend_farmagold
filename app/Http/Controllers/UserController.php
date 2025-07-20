<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Exceptions\JWTException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;

// php artisan make:controller NombreDelControlador --resource

class UserController extends Controller
{


    /**
     * Display a listing of the resource.
     */
    public function client()
    {
        try {
            $userId = auth()->id();
            $result = DB::select(
                'SELECT clientes.ruc, clientes.razon_social, clientes.direccion
             FROM clientes
             JOIN  user_cliente on clientes.id = user_cliente.id_Cliente
             WHERE user_cliente.id_Usuario = ?
             AND user_cliente.estado = 1',

                [$userId]
            );
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'code' => $e->getCode(),
                'message' => $e->getMessage()
            ], 500);
        }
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
        // Validar los datos de entrada
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:45|regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/',
            'lastname_p' => 'required|string|max:45|regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/',
            'lastname_m' => 'required|string|max:45|regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/',
            'dni' => 'required|numeric|digits:8',
            'email' => 'required|string|email|max:45',
            'password' => 'required|string|min:8',
            'rol' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // Llamar al procedimiento almacenado
            $result = DB::select('CALL SP_CrearUsuario(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $request->input('name'),
                $request->input('lastname_p'),
                $request->input('lastname_m'),
                $request->input('dni'),
                $request->input('email'),
                bcrypt($request->input('password')), // Encriptar contraseña
                $request->input('rol'),
                null,
                null,
                null,
                null,
            ]);

            // Obtener el mensaje del resultado
            return response()->json([
                'status' => $result[0]->status,
                'message' => $result[0]->mensaje
            ], $result[0]->status == 1 ? 201 : 400);
        } catch (\Exception $e) {
            Log::error('Error al crear usuario', [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
            ]);
            return response()->json([
                'code' => $e->getCode(),
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function storeClient(Request $request)
    {
        // Validar los datos de entrada
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:45|regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/',
            'lastname_p' => 'required|string|max:45|regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/',
            'lastname_m' => 'required|string|max:45|regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/',
            'dni' => 'required|numeric|digits:8',
            'email' => 'required|string|email|max:45',
            'password' => 'required|string|min:8',
            'ruc' => 'required|numeric|digits:11',
            'razon_social' => 'required|string|max:45|regex:/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ.,\-\s]+$/',
            'nombre_comercial' => 'required|string|max:45|regex:/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ.,\-\s]+$/',
            'direccion' => 'required|string|max:255|regex:/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ.,\-\s]+$/',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // Llamar al procedimiento almacenado
            $result = DB::select('CALL SP_CrearUsuario(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $request->input('name'),
                $request->input('lastname_p'),
                $request->input('lastname_m'),
                $request->input('dni'),
                $request->input('email'),
                bcrypt($request->input('password')), // Encriptar contraseña
                2,
                $request->input('nombre_comercial'),
                $request->input('ruc'),
                $request->input('razon_social'),
                $request->input('direccion'),
            ]);

            // Obtener el mensaje del resultado
            return response()->json([
                'status' => $result[0]->status,
                'message' => $result[0]->mensaje
            ], $result[0]->status == 1 ? 201 : 400);
        } catch (\Exception $e) {
            Log::error('Error al crear cliente', [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
            ]);
            return response()->json([
                'code' => $e->getCode(),
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        try {

            $userId = auth()->id();
            $result = DB::select(
                'SELECT users.id, users.name, users.last_name_p, users.last_name_m, users.email, GROUP_CONCAT(usuarios_roles.id_Rol) AS roles
             FROM users
             INNER JOIN usuarios_roles ON users.id = usuarios_roles.id_Usuario
             WHERE users.id = ?
               AND users.estado = 1
               AND usuarios_roles.estado = 1
             GROUP BY users.id, users.name, users.email',
                [$userId]
            );
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'code' => $e->getCode(),
                'message' => $e->getMessage()
            ], 500);
        }
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        // Obtener el usuario autenticado
        $userId = auth()->id();

        $validator = Validator::make($request->all(), [
            // 'name' => 'required|string|max:45',
            'email' => "required|string|email|max:45",
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {

            $updated = DB::table('users')
                ->where('id', $userId)
                ->update([
                    // 'name' => $request->name,
                    'email' => $request->input('email'),
                    'updated_at' => now(),
                ]);

            if ($updated) {
                return response()->json([
                    'message' => 'Usuario actualizado con éxito',
                ], 200);
            } else {
                return response()->json([
                    'message' => 'No se realizaron cambios o no se encontró el usuario'
                ], 404);
            }

        } catch (\Exception $e) {
            Log::error('Error al actualizar usuario', [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
            ]);
            return response()->json([
                'code' => $e->getCode(),
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'old_password' => 'required|string|max:255',
            'new_password' => 'required|string|min:8|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $old = $request->input('old_password');
            $new = $request->input('new_password');

            $userId = auth()->id();

            $userResult = DB::select(
                'SELECT password FROM users WHERE id = ? AND estado = 1',
                [$userId]
            );

            if (empty($userResult)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesión no autorizada o credenciales inválidas',
                ], 401);
            }

            $user = $userResult[0];

            if (!Hash::check($old, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Contraseña actual incorrecta',
                ], 401);
            }

            $result = DB::table('users')
                ->where('id', $userId)
                ->update([
                    'password' => bcrypt($new),
                    'updated_at' => now(),
                ]);

            if ($result) {
                return response()->json([
                    'success' => true,
                    'message' => 'Contraseña actualizada correctamente.',
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró el usuario o no hubo cambios.',
                ], 404);
            }

        } catch (\Exception $e) {
            Log::error('Error al actualizar la contraseña', [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
            ]);
            return response()->json([
                'code' => $e->getCode(),
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        try {
            // Obtener el usuario autenticado
            $userId = auth()->id();

            DB::transaction(function () use ($userId) {
                DB::table('users')
                    ->where('id', $userId)
                    ->update([
                        'estado' => 0,
                        'updated_at' => now(),
                    ]);

                DB::table('usuarios_roles')
                    ->where('id_Usuario', $userId)
                    ->update([
                        'estado' => 0,
                        'updated_at' => now(),
                    ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Usuario desactivado con éxito'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error al desactivar usuario', [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
            ]);
            return response()->json([
                'code' => $e->getCode(),
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function DesactivarUser(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'user' => 'required|numeric',
            'estado' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $userId = $request->input('user');

            DB::transaction(function () use ($userId) {
                DB::table('users')
                    ->where('id', $userId)
                    ->update([
                        'estado' => 0,
                        'updated_at' => now(),
                    ]);

                DB::table('usuarios_roles')
                    ->where('id_Usuario', $userId)
                    ->update([
                        'estado' => 0,
                        'updated_at' => now(),
                    ]);
            });
            return response()->json([
                'success' => true,
                'message' => 'Usuario desactivado con éxito'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error al desactivar usuario', [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
            ]);
            return response()->json([
                'code' => $e->getCode(),
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function loginUser(Request $request)
    {
        try {
            // Validar los datos de entrada
            $credentials = $request->only(['email', 'password']);

            if (empty($credentials['email']) || empty($credentials['password'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email y contraseña son requeridos',
                ], 401);
            }

            $email = $credentials['email'];
            $password = $credentials['password'];


            $userResult = DB::select(
                'SELECT users.id, users.name, users.last_name_p, users.last_name_m, users.email, users.password,
                    GROUP_CONCAT(usuarios_roles.id_Rol) AS roles, users.pedido
             FROM users
             INNER JOIN usuarios_roles ON users.id = usuarios_roles.id_Usuario
             WHERE users.email = ?
               AND users.estado = 1
               AND usuarios_roles.estado = 1
             GROUP BY users.id, users.name, users.email, users.password',
                [$email]
            );

            // Verificar si se encontró un usuario
            if (empty($userResult)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesión no autorizada o credenciales inválidas',
                ], 401);
            }

            $user = $userResult[0]; // Tomar el primer (y único) resultado del SP

            // Comparar la contraseña proporcionada con el hash almacenado
            if (!Hash::check($password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesión no autorizada o credenciales inválidas',
                ], 401);
            }


            // Preparar los roles
            $rolesArray = !empty($user->roles) ? explode(',', $user->roles) : [];

            // ⭐ CAMBIO PRINCIPAL: Agregar claims personalizados antes de generar el token
            $customClaims = [
                'roles' => $rolesArray,           // Los roles del usuario
                // 'name' => $user->name,            // Nombre (opcional, para no hacer consultas)
                // 'email' => $user->email           // Email (opcional, para no hacer consultas)
            ];
            $userModel = new User();
            $userModel->id = $user->id;
            $userModel->email = $user->email;
            $userModel->name = $user->name;
            $userModel->exists = true;

            // Generar el token JWT CON los claims personalizados
            // $token = auth('api')->claims($customClaims)->login(User::find($user->id));
            $token = auth('api')->claims($customClaims)->login($userModel);


            if (!$token) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede generar el token',
                ], 500);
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

            // Cookie normal (accesible desde JavaScript) - para datos del usuario
            $userData = json_encode([
                'user' => $user->name . ' ' . $user->last_name_p . ' ' . $user->last_name_m,
                'email' => $user->email,
                'roles' => explode(',', $user->roles),
                'pedido' => $user->pedido, // Agregar el pedido si es necesario
            ]);

            $cookieNormal = cookie(
                'cookie_user',            // Nombre de la cookie
                $userData,              // Datos del usuario (JSON)
                config('jwt.ttl'),      // Duración en minutos
                '/',                    // Path
                'localhost',            // Dominio
                config('app.env') === 'production', // Secure (HTTPS)
                false,                  // HttpOnly = false (accesible desde JS)
                false,                  // Raw
                'Lax'                   // SameSite
            );


            // Retornar la respuesta con la cookie
            return response()->json([
                'message' => 'Login successful',

            ])->withCookie($cookie)->withCookie($cookieNormal);

        } catch (\Exception $e) {
            // Manejo de errores y excepciones
            return response()->json([
                'message' => 'An error occurred during login',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function logoutUsr(Request $request)
    {
        try {
            // Invalidar el token actual
            auth()->invalidate(true);

            // Eliminar la cookie con el JWT
            $cookie = Cookie::forget('mi_cookie');
            $cookieNormal = Cookie::forget('cookie_user');


            return response()->json(['message' => 'Logout correcto'], 200)
                ->withCookie($cookie)
                ->withCookie($cookieNormal);

        } catch (JWTException $e) {
            return response()->json([
                'code' => $e->getCode(),
                'message' => $e->getMessage()
            ], 500);
        }
    }
}


// php artisan serve --host=localhost
