<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckRole;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // ============================================================
        // REGISTRO DEL MIDDLEWARE "CheckRole"
        // ============================================================
        //
        // En Laravel 11/12, los middlewares se registran en este archivo
        // (bootstrap/app.php), NO en Kernel.php como en versiones anteriores.
        //
        // $middleware->alias() asigna un "apodo" al middleware para poder
        // usarlo en las rutas con ->middleware('role:admin,tecnico').
        //
        // Ejemplo de uso en web.php:
        //   Route::get('/admin', ...)->middleware('role:admin');
        //   Route::get('/tickets', ...)->middleware('role:admin,tecnico');
        //
        $middleware->alias([
            'role' => CheckRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
