<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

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
            $content_o = $request->has('content_o') ? json_encode($request->content_o) : null;

            // Llamar al procedimiento almacenado
            $result = DB::select('CALL SP_RegistrarPagina(?, ?, ?)', [
                $request->page,
                json_encode($request->content),
                $content_o,
            ]);

            // Obtener el mensaje del resultado
            $message = $result[0]->mensaje;

            return response()->json([
                'message' => $message
            ], 201);

        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // public function store(Request $request)
    // {
    //     try {
    //         // Validar los datos de entrada
    //         $validator = Validator::make($request->all(), [
    //             'page' => 'required|string|max:45',
    //             'content' => 'required|array',
    //             'content_o' => 'nullable|array',
    //         ]);

    //         if ($validator->fails()) {
    //             return response()->json(['errors' => $validator->errors()], 422);
    //         }

    //         // Asignar null a content_o si no está presente
    //         $content_o = $request->has('content_o') ? json_encode($request->content_o) : null;


    //         // Llamar al procedimiento almacenado
    //         $result = DB::select('CALL SP_RegistrarPagina(?, ?, ?)', [
    //             $request->page,
    //             json_encode($request->content),
    //             $content_o,
    //         ]);

    //         // Obtener el mensaje del resultado
    //         $message = $result[0]->mensaje;

    //         return response()->json([

    //             'message' => $message
    //         ], 201);

    //     } catch (\Illuminate\Database\QueryException $e) {
    //         // Capturar SIGNAL lanzado desde MySQL
    //         $errorMsg = $e->getMessage();

    //         // Detectar el mensaje específico de concurrencia
    //         if (str_contains($errorMsg, 'Error de concurrencia')) {
    //             return response()->json([
    //                 'error' => 'Error de concurrencia: los datos han cambiado en la base de datos.'
    //             ], 409); // Código HTTP 409 Conflict
    //         }

    //         // Otro error SQL
    //         return response()->json(['error' => $errorMsg], 500);

    //     } catch (\Exception $e) {
    //         return response()->json(['error' => $e->getMessage()], 500);
    //     }
    // }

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
            return response()->json(['error' => $e->getMessage()], 500);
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
