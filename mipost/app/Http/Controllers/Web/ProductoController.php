<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductoIndexRequest;
use App\Http\Requests\ProductoRequest;
use App\Models\Producto;
use App\Queries\ProductoQuery;
use App\Services\ProductoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductoController extends Controller
{
    public function __construct(private ProductoQuery $query, private ProductoService $service) {}

    public function index(ProductoIndexRequest $request): View
    {
        $papelera = $request->routeIs('productos.papelera');
        $productos = $this->query->paginate($request->validated(), $papelera);

        return view($request->ajax() ? 'productos.tabla' : 'productos.index', compact('productos', 'papelera'));
    }

    public function create(): View
    {
        return view('productos.form', ['producto' => new Producto]);
    }

    public function show(Producto $producto): View
    {
        return view('productos.show', compact('producto'));
    }

    public function edit(Producto $producto): View
    {
        return view('productos.form', compact('producto'));
    }

    public function store(ProductoRequest $request): RedirectResponse
    {
        $producto = $this->service->save(new Producto, $request->validated());

        return to_route('productos.show', $producto)->with('status', 'Producto creada.');
    }

    public function update(ProductoRequest $request, Producto $producto): RedirectResponse
    {
        $this->service->save($producto, $request->validated());

        return to_route('productos.show', $producto)->with('status', 'Producto actualizada.');
    }

    public function destroy(Producto $producto): RedirectResponse
    {
        $this->service->delete($producto->id);

        return to_route('productos.index')->with('status', 'Producto enviada a la papelera.');
    }

    public function restore(int $id): RedirectResponse
    {
        $this->service->restore($id);

        return to_route('productos.papelera')->with('status', 'Producto restaurada.');
    }
}
