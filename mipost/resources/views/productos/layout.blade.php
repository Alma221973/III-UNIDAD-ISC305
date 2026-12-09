<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | MiPost</title>
    <link rel="stylesheet" href="{{ asset('css/productos.css') }}">
</head>
<body>
    <header>
        <nav aria-label="MiPost">
            <a href="{{ route('dashboard') }}">MiPost</a>
            <a href="{{ route('productos.index') }}">Productos</a>
            <a href="{{ route('productos.papelera') }}">Papelera</a>
        </nav>
    </header>
    <main>
        @if (session('status')) <p class="notice" role="status">{{ session('status') }}</p> @endif
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>
