<p>{{ $productos->total() }} {{ $productos->total() === 1 ? 'producto' : 'productos' }}</p>
@if ($productos->isEmpty())
    <p>No hay productos en esta página.</p>
@else
    <div class="table-scroll">
        <table>
            <thead><tr><th scope="col">Nombre</th><th scope="col">Código</th><th scope="col">Creado</th><th scope="col">Acciones</th></tr></thead>
            <tbody>
                @foreach ($productos as $producto)
                    <tr>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ $producto->codigo }}</td>
                        <td>{{ $producto->created_at->format('d/m/Y') }}</td>
                        <td>
                            @if ($papelera)
                                <form method="post" action="{{ route('productos.restore', $producto->id) }}">
                                    @csrf
                                    <button type="submit">Restaurar</button>
                                </form>
                            @else
                                <a href="{{ route('productos.show', $producto) }}">Ver</a>
                                <a href="{{ route('productos.edit', $producto) }}">Editar</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@if ($productos->hasPages() || $productos->currentPage() > 1)
    <nav class="pages" aria-label="Paginación">
        @if ($productos->previousPageUrl()) <a data-page-link href="{{ $productos->previousPageUrl() }}">Anterior</a> @endif
        <span>Página {{ $productos->currentPage() }} de {{ $productos->lastPage() }}</span>
        @if ($productos->nextPageUrl()) <a data-page-link href="{{ $productos->nextPageUrl() }}">Siguiente</a> @endif
    </nav>
@endif
