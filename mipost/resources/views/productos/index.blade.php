@extends('productos.layout')
@section('title', $papelera ? 'Papelera de productos' : 'Productos')
@section('content')
    @php($listRoute = $papelera ? 'productos.papelera' : 'productos.index')
    <div class="heading">
        <h1>{{ $papelera ? 'Papelera de productos' : 'Productos' }}</h1>
        @unless ($papelera) <a class="button" href="{{ route('productos.create') }}">Nuevo producto</a> @endunless
    </div>
    <form class="filters" method="get" action="{{ route($listRoute) }}" data-list-form data-region="productos-resultados">
        <label>Nombre o código <input type="search" name="q" maxlength="100" value="{{ request('q') }}"></label>
        <label>Creado desde <input type="date" name="fecha_desde" value="{{ request('fecha_desde') }}"></label>
        <label>Creado hasta <input type="date" name="fecha_hasta" value="{{ request('fecha_hasta') }}"></label>
        <label>Por página
            <select name="per_page">
                @foreach ([10, 15, 25, 50] as $size)
                    <option value="{{ $size }}" @selected((int) request('per_page', 15) === $size)>{{ $size }}</option>
                @endforeach
            </select>
        </label>
        <button type="submit">Filtrar</button>
        <a href="{{ route($listRoute) }}" data-list-clear>Limpiar</a>
    </form>
    @if ($errors->any()) <p role="alert">{{ $errors->first() }}</p> @endif
    <p data-list-status role="status" aria-live="polite"></p>
    <section id="productos-resultados" data-list-region aria-label="Resultados">
        @include('productos.tabla')
    </section>
@endsection
@push('scripts')
    <script src="{{ asset('js/productos-listado.js') }}" type="module"></script>
@endpush
