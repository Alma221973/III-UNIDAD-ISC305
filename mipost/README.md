<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Base ISC305

MiPost usa Laravel 13. Ejecuta `composer check-platform-reqs` para comprobar la
versión de PHP y las extensiones que exige el lockfile. Habilita PDO SQLite para
la configuración local y las pruebas.

- Web: abre `/login` con una cuenta existente. El área privada está en
  `/dashboard`. El cierre de sesión usa `POST /logout`.
- API: `POST /api/login` recibe `email` y `password` y devuelve un token de
  dos horas. Envía `Authorization: Bearer <token>` para `GET /api/me` y
  `POST /api/logout`. El cierre de sesión revoca el token de la petición.
- Postman: importa [la colección de autenticación](docs/mipost-auth.postman_collection.json).
  Configura `base_url`, usa las credenciales de tu cuenta y copia el token
  de la respuesta a la variable local `token`.
- Base de datos: revisa `php artisan migrate:status` en tu base local y
  aplica con `php artisan migrate` las migraciones pendientes autorizadas.
  Sanctum necesita la tabla `personal_access_tokens`.
- Pruebas: `php artisan test` usa SQLite en memoria.
- Los modelos de negocio que extiendan `ModelBase` requieren los campos
  `created_by`, `updated_by`, `deleted_by`, timestamps y `deleted_at`.
  Excluye los responsables de la asignación masiva y ejecuta el borrado y la
  restauración desde una instancia dentro de una transacción, siguiendo
  la referencia de auditoría de la skill.

## Productos

En el área privada, abre `/productos`. El módulo busca por nombre o código,
filtra por fecha de creación y pagina en el servidor. La papelera ofrece los
mismos filtros y permite restaurar registros. Los usuarios autenticados
comparten acceso al módulo.

La API Sanctum ofrece `GET/POST /api/productos`,
`GET/PUT/PATCH/DELETE /api/productos/{producto}`,
`GET /api/productos/papelera` y `POST /api/productos/{id}/restaurar`.
Los listados aceptan `q`, `fecha_desde`, `fecha_hasta`, `page` y `per_page`.
Consulta la carpeta Productos de la colección Postman y establece `producto_id`
con el ID devuelto al crear un producto.

Usa `Producto::factory()->make()` para construir un objeto sin guardarlo.
Para persistir con `create()`, autentica primero al usuario que debe quedar
registrado como creador. La factory genera nombre, descripción y código.
