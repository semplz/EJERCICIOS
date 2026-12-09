# Archivos de aplicación

Voy a crear primero un proyecto vacío de Laravel 13:

```bash
composer create-project laravel/laravel mi-practica "^13.0" --no-scripts
cd mi-practica
```

Copiaré los archivos de esta carpeta respetando sus rutas relativas. No copiaré la carpeta como un subdirectorio del proyecto. Después copiaré `.env.example` a `.env`, configuraré `SESSION_DRIVER=file`, `CACHE_STORE=file` y `QUEUE_CONNECTION=sync`, ejecutaré `php artisan key:generate` y, finalmente, `php artisan route:list` y `php artisan serve`. Así no necesito tablas de base de datos.

No necesito MySQL ni migraciones. La carpeta `vendor` la instala Composer en mi equipo.
