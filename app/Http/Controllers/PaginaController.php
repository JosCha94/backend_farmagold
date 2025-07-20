<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
class PaginaController extends Controller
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
            DB::statement('SET @user_id = ?', [auth()->id()]);
            // Validar los datos de entrada
            $validator = Validator::make($request->all(), [
                'page' => 'required|string|max:45',
                'content' => 'required|array',
                'content_o' => 'nullable|array',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            // Asignar null a content_o si no está presente
            $page = $request->input('page');
            $content = $request->input('content');
            $content_o = $request->has('content_o') ? json_encode($request->input('content_o')) : null;

            // $content_o = $request->has('content_o') ? json_encode($request->content_o) : null;

            // Llamar al procedimiento almacenado
            $result = DB::select('CALL SP_RegistrarPagina(?, ?, ?)', [
                $page,
                json_encode($content),
                $content_o,
            ]);

            // Obtener el mensaje del resultado
            return response()->json([
                'status' => $result[0]->status,
                'message' => $result[0]->mensaje
            ], $result[0]->status == 1 ? 201 : 400);
        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('Error al crear/editar la página', [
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
    public function show(string $page)
    {
        try {

            $pages = explode(',', $page);

            $placeholders = implode(',', array_fill(0, count($pages), '?'));

            $query = "
                SELECT paginas.pagina, paginas.contenido
                FROM paginas
                WHERE paginas.pagina IN ($placeholders)
            ";

            $result = DB::select($query, $pages);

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
