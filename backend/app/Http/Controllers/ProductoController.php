<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProductoRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Events\StockBajoAlerta;
use OpenApi\Attributes as OA; // Importamos el alias de OpenAPI para los atributos

class ProductoController extends Controller
{
    use AuthorizesRequests;

    #[OA\Get(
        path: "/v1/productos",
        summary: "Obtener listado de productos v1",
        description: "Retorna una lista paginada de productos con filtros básicos de búsqueda y categorías.",
        operationId: "getProductosList",
        tags: ["Productos"]
    )]
    #[OA\Parameter(name: "busqueda", in: "query", description: "Filtrar por nombre o descripción", required: false, schema: new OA\Schema(type: "string"))]
    #[OA\Parameter(name: "categoria", in: "query", description: "Filtrar por ID de la categoría", required: false, schema: new OA\Schema(type: "integer"))]
    #[OA\Parameter(name: "precio_min", in: "query", description: "Precio mínimo", required: false, schema: new OA\Schema(type: "number", format: "float"))]
    #[OA\Parameter(name: "precio_max", in: "query", description: "Precio máximo", required: false, schema: new OA\Schema(type: "number", format: "float"))]
    #[OA\Parameter(name: "orden", in: "query", description: "Campo de ordenamiento", required: false, schema: new OA\Schema(type: "string"))]
    #[OA\Response(response: 200, description: "Operación exitosa con listado paginado")]
    #[OA\Response(response: 500, description: "Error interno del servidor")]
    public function index(Request $request)
    {
        $productos = Producto::with('categoria')
            ->buscar($request->query('busqueda'))
            ->deCategoria($request->query('categoria'))
            ->precioEntre($request->query('precio_min'), $request->query('precio_max'))
            ->ordenarPor($request->query('orden'))
            ->paginate(15);

        return response()->json($productos, 200);
    }

    public function toArray($request): array 
    {
        return [
            'id'          => $this->id,
            'nombre'      => $this->nombre,
            'precio'      => $this->precio,
            'stock'       => $this->stock,
            'imagen_url'  => $this->imagen ? asset('storage/' . $this->imagen) : null,
            'created_at'  => $this->created_at,
        ];
    }

    #[OA\Post(
        path: "/v1/productos",
        summary: "Crear un nuevo producto (Admin)",
        description: "Guarda un producto en el sistema. Requiere token Bearer de Administrador.",
        operationId: "storeProducto",
        tags: ["Productos"],
        security: [["bearerAuth" => []]]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["nombre", "precio", "stock"],
            properties: [
                new OA\Property(property: "nombre", type: "string", example: "Taladro Rotomartillo DeWalt"),
                new OA\Property(property: "descripcion", type: "string", example: "Taladro profesional de 20V"),
                new OA\Property(property: "precio", type: "number", format: "float", example: 1899.50),
                new OA\Property(property: "stock", type: "integer", example: 15),
                new OA\Property(property: "categoria_id", type: "integer", example: 1)
            ]
        )
    )]
    #[OA\Response(response: 201, description: "Producto creado con éxito")]
    #[OA\Response(response: 401, description: "No autenticado")]
    #[OA\Response(response: 403, description: "No autorizado (No es admin)")]
    #[OA\Response(response: 422, description: "Datos de validación incorrectos")]
    public function store(StoreProductoRequest $request)
    {
        $this->authorize('create', Producto::class);

        try {
            $data = [
                'nombre'       => $request->nombre,
                'descripcion'  => $request->descripcion ?? '',
                'precio'       => $request->precio,
                'stock'        => $request->stock,
                'categoria_id' => $request->categoria_id ?: null,
                'imagen_url'   => null
            ];

            if ($request->hasFile('imagen')) {
                $path = $request->file('imagen')->store('productos', 'public');
                $data['imagen_url'] = asset('storage/' . $path);
            }

            $producto = \App\Models\Producto::create($data);

            return response()->json($producto, 201);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al guardar el producto',
                'detalles' => $e->getMessage()
            ], 500);
        }
    }

    #[OA\Get(
        path: "/v1/productos/{id}",
        summary: "Obtener detalles de un producto",
        description: "Devuelve la información completa de un único producto por su ID.",
        operationId: "getProductoById",
        tags: ["Productos"]
    )]
    #[OA\Parameter(name: "id", in: "path", description: "ID del producto", required: true, schema: new OA\Schema(type: "string"))]
    #[OA\Response(response: 200, description: "Producto encontrado con éxito")]
    #[OA\Response(response: 404, description: "Producto no encontrado")]
    public function show(string $id)
    {
        $producto = Producto::find($id);
        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }
        return response()->json($producto, 200);
    }

    #[OA\Put(
        path: "/v1/productos/{id}",
        summary: "Actualizar un producto existente",
        description: "Modifica los datos de un producto por su ID. Si el stock baja a 5 o menos, dispara una alerta en tiempo real.",
        operationId: "updateProducto",
        tags: ["Productos"],
        security: [["bearerAuth" => []]]
    )]
    #[OA\Parameter(name: "id", in: "path", description: "ID del producto", required: true, schema: new OA\Schema(type: "string"))]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: "nombre", type: "string", example: "Taladro DeWalt Modificado"),
                new OA\Property(property: "precio", type: "number", format: "float", example: 1950.00),
                new OA\Property(property: "stock", type: "integer", example: 4)
            ]
        )
    )]
    #[OA\Response(response: 200, description: "Producto modificado con éxito")]
    #[OA\Response(response: 401, description: "No autenticado")]
    #[OA\Response(response: 403, description: "No autorizado")]
    #[OA\Response(response: 404, description: "Producto no encontrado")]
    public function update(Request $request, string $id)
    {
        $producto = Producto::find($id);
        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }
        
        $this->authorize('update', $producto);
        
        $producto->update($request->all());

        if ($producto->stock <= 5) {
            broadcast(new StockBajoAlerta($producto, $producto->stock));
        }

        return response()->json($producto, 200);
    }

    #[OA\Delete(
        path: "/v1/productos/{id}",
        summary: "Eliminar un producto",
        description: "Remueve de forma física o lógica un producto del sistema por su ID.",
        operationId: "deleteProducto",
        tags: ["Productos"],
        security: [["bearerAuth" => []]]
    )]
    #[OA\Parameter(name: "id", in: "path", description: "ID del producto", required: true, schema: new OA\Schema(type: "string"))]
    #[OA\Response(response: 204, description: "Producto eliminado correctamente (Sin contenido en respuesta)")]
    #[OA\Response(response: 401, description: "No autenticado")]
    #[OA\Response(response: 403, description: "No autorizado")]
    #[OA\Response(response: 404, description: "Producto no encontrado")]
    public function destroy(string $id)
    {
        $producto = Producto::find($id);
        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        $this->authorize('delete', $producto);
        $producto->delete();
        return response()->json(null, 204);
    }
}