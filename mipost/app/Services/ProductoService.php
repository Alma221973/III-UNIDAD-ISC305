<?php
namespace App\Services;

use App\Models\Producto;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ProductoService
{
    public function save(Producto $producto, array $attributes): Producto
    {
        $producto->fill($attributes)->saveOrFail();

        return $producto;
    }

    public function delete(int $id): void
    {
        DB::transaction(function () use ($id): void {
            $producto = Producto::lockForUpdate()->findOrFail($id);
            if ($producto->delete() === false) {
                throw new RuntimeException('No se pudo eliminar la producto.');
            }
        });
    }

    public function restore(int $id): Producto
    {
        return DB::transaction(function () use ($id): Producto {
            $producto = Producto::onlyTrashed()->lockForUpdate()->findOrFail($id);
            if ($producto->restore() === false) {
                throw new RuntimeException('No se pudo restaurar la producto.');
            }

            return $producto;
        });
    }
}
