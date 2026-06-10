<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Http\Resources\CategoriaResource;
use App\Http\Resources\ProductoResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use OpenApi\Attributes as OA;

class CategoriaController extends Controller
{
    #[OA\Get(
        path: "/v1/categorias",
        summary: "Obtener listado de categorías (Optimizado con Caché)",
        description: "Retorna todas las categorías almacenadas utilizando caché adaptativa. La segunda petición no toca la BD.",
        operationId: "getCategoriasList",
        tags: ["Categorías"]
    )]
    #[OA\Response(
        response: 200, 
        description: "Listado recuperado con éxito",
        content: new OA\JsonContent(
            type: "object",
            properties: [
                new OA\Property(property: "data", type: "array", items: new OA\Items(type: "object"))
            ]
        )
    )]
    public function index()
    {
        $categorias = Cache::remember('categorias.todas', 3600, function () {
            return CategoriaResource::collection(
                Categoria::with('productos')->get()
            )->resolve();
        });

        return response()->json(['data' => $categorias], 200);
    }

    public function productos(Categoria $categoria)
    {
        $productos = $categoria->productos; 
        return ProductoResource::collection($productos);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:categorias,nombre',
        ]);

        $categoria = Categoria::create($validated);
    
        Cache::forget('categorias.todas');

        return response()->json(new CategoriaResource($categoria), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Categoria $categoria)
    {    
        return response()->json(new CategoriaResource($categoria->load('productos')), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categoria $categoria)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:categorias,nombre,' . $categoria->id,
        ]);

        $categoria->update($validated);
    
        Cache::forget('categorias.todas');

        return response()->json(new CategoriaResource($categoria), 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categoria $categoria)
    {
        $categoria->delete();

        Cache::forget('categorias.todas');

        return response()->json([
            'message' => 'Categoría eliminada con éxito y caché invalidada'
        ], 200);
    }
}