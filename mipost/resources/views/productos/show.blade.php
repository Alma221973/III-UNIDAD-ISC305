@extends('productos.layout')
@section('title', $producto->nombre)
@section('content')
    <h1>{{ $producto->nombre }}</h1>
    <section class="panel">
        <dl>
            <dt>Código</dt><dd>{{ $producto->codigo }}</dd>
            <dt>Descripción</dt><dd>{{ $producto->descripcion }}</dd>
        </dl>
        <a class="button" href="{{ route('productos.edit', $producto) }}">Editar</a>
        <details>
            <summary>Enviar a la papelera</summary>
            <form method="post" action="{{ route('productos.destroy', $producto) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="danger">Confirmar borrado suave</button>
            </form>
        </details>
    </section>
@endsection
