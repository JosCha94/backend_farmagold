<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\UserRol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Exceptions\JWTException;

class ClientController extends Controller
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
        try {
            // Validar los datos de entrada
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            // Crear el nuevo usuario
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            $userrol = UserRol::create([
                'fk_Usuario' => $user->id,
                'fk_Rol' => 2,
            ]);

            return response()->json(['user' => $user, 'message' => 'Usuario registrado con éxito'], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }


    public function login(Request $request)
    {
        $credentials = request(['email', 'password']);

        if (!$token = auth(guard: 'api')->attempt($credentials)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        $user = auth()->user();
        if ($user->estado !== 1) {
            return response()->json(['message' => 'Access denied: User is inactive'], 403);
        }
        $userRole = UserRol::where('fk_Usuario', $user->id)->where('fk_Rol', 2)->where('estado', 1)->first();

        if (!$userRole) {
            return response()->json(['message' => 'Access denied: User does not have the "cliente" role'], 403);

        } else {
            return response()->json(['token' => $token]);
        }

    }

}
