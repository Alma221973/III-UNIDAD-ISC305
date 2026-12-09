@extends('productos.layout')
@section('title', $producto->exists ? 'Editar producto' : 'Nuevo producto')
@section('content')
    <h1>{{ $producto->exists ? 'Editar producto' : 'Nuevo producto' }}</h1>
    <form class="panel fields" method="post" action="{{ $producto->exists ? route('productos.update', $producto) : route('productos.store') }}">
        @csrf
        @if ($producto->exists) @method('PUT') @endif
        <label for="nombre">Nombre</label>
        <input id="nombre" name="nombre" maxlength="255" value="{{ old('nombre', $producto->nombre) }}" required>
        @error('nombre') <span role="alert">{{ $message }}</span> @enderror
        <label for="codigo">Código</label>
        <input id="codigo" name="codigo" maxlength="255" value="{{ old('codigo', $producto->codigo) }}" required>
        @error('codigo') <span role="alert">{{ $message }}</span> @enderror
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" rows="5" maxlength="10000" required>{{ old('descripcion', $producto->descripcion) }}</textarea>
        @error('descripcion') <span role="alert">{{ $message }}</span> @enderror
        <div class="actions"><button type="submit">Guardar</button><a href="{{ route('productos.index') }}">Cancelar</a></div>
    </form>
@endsection
