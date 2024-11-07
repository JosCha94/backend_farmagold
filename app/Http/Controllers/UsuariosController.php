<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuarios;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UsuariosController extends Controller
{
    // Asegúrate de importar el modelo Usuarios

    public function login(Request $request)
    {
        $email = $request->input('email');

        $password = $request->input('password');

        $usuario = DB::table('usuarios')->where('email', $email)->first();
        if (!$usuario) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        if (!Hash::check($password, $usuario->password)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $id = DB::table('usuarios')->where('email', $email)->value('id');

        return $id;
        // Retornar el token JWT
        // return response()->json(['token' => $token]);

    }


    public function logout(Request $request)
    {
        try {
            auth()->logout();

            return response()->json(['message' => 'Logout correcto'], 200);
        } catch (JWTException $exception) {

            return response()->json(['message' => 'Error al cerrar sesión'], 500);
        }
    }



    public function store(Request $request)
    {
        // Validar los datos de entrada
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:usuarios',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Crear el nuevo usuario en la tabla usuarios
        $usuario = Usuarios::create([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return response()->json(['user' => $usuario, 'message' => 'Usuario registrado con éxito'], 201);
    }

    public function updateNombre(Request $request)
    {
        // Validar el nuevo nombre
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // Obtener el usuario autenticado
            $usuario = auth()->user();

            // Actualizar el nombre del usuario
            $usuario->nombre = $request->nombre;
            $usuario->save();

            return response()->json(['user' => $usuario, 'message' => 'Nombre actualizado con éxito'], 200);

        } catch (JWTException $exception) {
            return response()->json(['message' => 'Error de autenticación'], 500);
        }
    }

    public function update2(Request $request, $id)
    {
        // Validar los datos de entrada
        $validator = Validator::make($request->all(), [
            'nombre' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . $id,
            'password' => 'sometimes|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Buscar el usuario por su ID
        $user = Usuarios::find($id);

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        // Actualizar los campos del usuario solo si están presentes en la solicitud
        $user->nombre = $request->nombre ?? $user->nombre;
        $user->email = $request->email ?? $user->email;
        if ($request->has('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return response()->json(['user' => $user, 'message' => 'Usuario actualizado con éxito'], 200);
    }

    public function update3(Request $request)
    {
        // Obtener el usuario autenticado
        $authenticatedUser = auth('api')->user();

        if (!$authenticatedUser) {
            return response()->json(['message' => 'Usuario no autenticado'], 401);
        }

        // Validar los datos de entrada
        $validator = Validator::make($request->all(), [
            'nombre' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:usuarios,email,' . $authenticatedUser->id,
            'password' => 'sometimes|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Buscar el usuario autenticado
        $user = Usuarios::find($authenticatedUser->id);

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        // Actualizar los campos del usuario solo si están presentes en la solicitud
        $user->nombre = $request->nombre ?? $user->nombre;
        $user->email = $request->email ?? $user->email;
        if ($request->has('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return response()->json(['user' => $user, 'message' => 'Usuario actualizado con éxito'], 200);
    }



}



// public function update3(Request $request, $id)
// {
//     // Obtener el usuario autenticado
//     $authenticatedUser = Auth::user();

//     // Verificar que el usuario autenticado es el mismo que intenta actualizar el registro
//     if ($authenticatedUser->id != $id) {
//         return response()->json(['message' => 'No autorizado para actualizar este usuario'], 403);
//     }

//     // Validar los datos de entrada
//     $validator = Validator::make($request->all(), [
//         'nombre' => 'sometimes|string|max:255',
//         'email' => 'sometimes|string|email|max:255|unique:users,email,' . $id,
//         'password' => 'sometimes|string|min:8',
//     ]);

//     if ($validator->fails()) {
//         return response()->json(['errors' => $validator->errors()], 422);
//     }

//     // Buscar el usuario por su ID
//     $user = Usuarios::find($id);

//     if (!$user) {
//         return response()->json(['message' => 'Usuario no encontrado'], 404);
//     }

//     // Actualizar los campos del usuario solo si están presentes en la solicitud
//     $user->nombre = $request->nombre ?? $user->nombre;
//     $user->email = $request->email ?? $user->email;
//     if ($request->has('password')) {
//         $user->password = Hash::make($request->password);
//     }

//     $user->save();

//     return response()->json(['user' => $user, 'message' => 'Usuario actualizado con éxito'], 200);
// }
