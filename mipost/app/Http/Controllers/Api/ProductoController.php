<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductoIndexRequest;
use App\Http\Requests\ProductoRequest;
use App\Models\Producto;
use App\Queries\ProductoQuery;
use App\Services\ProductoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class ProductoController extends Controller
{
    public function __construct(private ProductoQuery $query, private ProductoService $service) {}

    public function index(ProductoIndexRequest $request): JsonResponse
    {
        return response()->json($this->query->paginate($request->validated(), $request->routeIs('api.productos.papelera')));
    }

    public function show(Producto $producto): JsonResponse
    {
        return response()->json($producto);
    }

    public function store(ProductoRequest $request): JsonResponse
    {
        return response()->json($this->service->save(new Producto, $request->validated()), 201);
    }

    public function update(ProductoRequest $request, Producto $producto): JsonResponse
    {
        return response()->json($this->service->save($producto, $request->validated()));
    }

    public function destroy(Producto $producto): Response
    {
        $this->service->delete($producto->id);

        return response()->noContent();
    }

    public function restore(int $id): JsonResponse
    {
        return response()->json($this->service->restore($id));
    }
}
