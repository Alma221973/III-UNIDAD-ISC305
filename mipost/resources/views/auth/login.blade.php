<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión | MiPost</title>
</head>
<body>
    <main>
        <h1>Iniciar sesión en MiPost</h1>
        <form method="post" action="{{ route('login.store') }}">
            @csrf
            <p>
                <label for="email">Correo electrónico</label>
                <input id="email" name="email" type="email" autocomplete="username" value="{{ old('email') }}" required>
                @error('email') <span role="alert">{{ $message }}</span> @enderror
            </p>
            <p>
                <label for="password">Contraseña</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
                @error('password') <span role="alert">{{ $message }}</span> @enderror
            </p>
            <button type="submit">Iniciar sesión</button>
        </form>
    </main>
</body>
</html>
