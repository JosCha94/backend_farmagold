<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class RolesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $result = DB::select(
                'SELECT
                r.id,
                r.rol
            FROM roles r
            WHERE r.estado = 1'
            );

            return response()->json([
                'success' => true,
                'data' => $result,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'code' => $e->getCode(),
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function DestroyUserRol(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'userId' => 'required|numeric',
            'rolId' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        try {
            $userId = $request->input('userId');
            $rolId = $request->input('rolId');

            // 1ª LLAMADA: Verificar roles activos y si el rol específico existe
            $validacion = DB::select(
                'SELECT
                COUNT(*) as total_roles,
                SUM(CASE WHEN id_Rol = ? THEN 1 ELSE 0 END) as rol_existe
             FROM usuarios_roles
             WHERE id_Usuario = ? AND estado = 1',
                [$rolId, $userId]
            );

            $totalRolesActivos = $validacion[0]->total_roles;
            $rolExiste = $validacion[0]->rol_existe;

            // Verificar que el rol a desactivar existe y está activo
            if ($rolExiste == 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'El rol especificado no existe o ya está desactivado para este usuario.',
                ], 404);
            }

            // Si solo tiene 1 rol activo, no permitir la eliminación
            if ($totalRolesActivos <= 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede desactivar el rol. El usuario debe tener al menos un rol activo.',
                ], 400);
            }

            // 2ª LLAMADA: Si tiene más de 1 rol activo, proceder con la desactivación
            $affectedRows = DB::update(
                'UPDATE usuarios_roles SET estado = 0 WHERE id_Usuario = ? AND id_Rol = ?',
                [$userId, $rolId]
            );

            return response()->json([
                'success' => true,
                'message' => 'Rol desactivado correctamente',
                'affected' => $affectedRows
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error al desactivar el rol del usuario', [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
            ]);
            return response()->json([
                'success' => false,
                'code' => $e->getCode(),
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // ----------------------------------------------------------------
    public function usersRol()
    {
        try {
            $result = DB::select(
                'SELECT
                u.id,
                u.name,
                u.last_name_p,
                u.last_name_m,
                u.estado,
                GROUP_CONCAT(ur.id_Rol SEPARATOR \', \') AS roles
            FROM users u
            JOIN usuarios_roles ur ON u.id = ur.id_Usuario
            WHERE ur.estado = 1
            GROUP BY u.id, u.name, u.last_name_p, u.last_name_m, u.estado'
            );

            return response()->json([
                'success' => true,
                'data' => $result,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'code' => $e->getCode(),
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function asignarRolUsuario(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user' => 'required|numeric',
            'rol' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Obtener los valores del request
        $userId = $request->input('user');
        $rolId = $request->input('rol');

        try {
            DB::beginTransaction();

            // Buscar si ya existe ese usuario-rol
            $registro = DB::table('usuarios_roles')
                ->where('id_Usuario', $userId)
                ->where('id_Rol', $rolId)
                ->first();

            if ($registro) {
                if ($registro->estado == 1) {
                    // Ya existe y está activo → ERROR
                    return response()->json([
                        'status' => 0,
                        'mensaje' => 'El usuario ya tiene asignado este rol y está activo.',
                    ], 409);
                } else {
                    // Existe pero está desactivado → ACTUALIZAR
                    DB::table('usuarios_roles')
                        ->where('id_Usuario', $userId)
                        ->where('id_Rol', $rolId)
                        ->update([
                            'estado' => 1,
                            'updated_at' => now()
                        ]);
                }
            } else {
                // No existe → INSERTAR
                DB::table('usuarios_roles')->insert([
                    'id_Usuario' => $userId,
                    'id_Rol' => $rolId,
                    'created_at' => now(),
                    'estado' => 1
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => 1,
                'mensaje' => 'Rol asignado correctamente.',
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error al asignar rol al usuario', [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
            ]);
            DB::rollBack();

            return response()->json([
                'status' => 0,
                'mensaje' => 'Ocurrió un error inesperado: ' . $e->getMessage(),
                'code' => $e->getCode()
            ], 500);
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
}
