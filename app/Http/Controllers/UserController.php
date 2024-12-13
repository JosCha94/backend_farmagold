<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Exceptions\JWTException;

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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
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

    public function logout(Request $request)
    {
        try {
            // Invalidar el token actual
            auth()->invalidate(true);

            return response()->json(['message' => 'Logout correcto'], 200);
        } catch (JWTException $exception) {

            return response()->json(['message' => 'Error al cerrar sesión'], 500);
        }
    }

}
