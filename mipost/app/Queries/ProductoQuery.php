<?php

namespace App\Queries;

use App\Models\Producto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class ProductoQuery
{
    public function paginate(array $filters, bool $papelera = false): LengthAwarePaginator
    {
        $query = Producto::query();

        if ($papelera) {
            $query->onlyTrashed();
        }
        if (filled($filters['q'] ?? null)) {
            $pattern = '%'.$filters['q'].'%';
            $query->where(fn ($query) => $query->whereLike('nombre', $pattern)
                ->orWhereLike('codigo', $pattern));
        }
        if ($filters['fecha_desde'] ?? null) {
            $query->where('created_at', '>=', Carbon::parse($filters['fecha_desde'])->startOfDay());
        }
        if ($filters['fecha_hasta'] ?? null) {
            $query->where('created_at', '<', Carbon::parse($filters['fecha_hasta'])->addDay()->startOfDay());
        }

        return $query->orderBy('id')->paginate((int) ($filters['per_page'] ?? 15))
            ->appends(Arr::except($filters, 'page'));
    }
}
