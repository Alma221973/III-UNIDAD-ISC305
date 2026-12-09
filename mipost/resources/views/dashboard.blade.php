<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mi cuenta | MiPost</title>
</head>
<body>
    <main>
        <h1>Mi cuenta</h1>
        <p>{{ auth()->user()->name }}</p>
        <p><a href="{{ route('productos.index') }}">Administrar productos</a></p>
        <form method="post" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    </main>
</body>
</html>
