<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ClientController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Las rutas API se cargan con el prefix "api" (ej: /api/clients).
| Lo define bootstrap/app.php en ->withRouting(api: ...).
|
| IMPORTANTE: Estas rutas son PÚBLICAS para que el profesor
| pueda probarlas directamente desde el navegador.
| En producción se protegerían con Sanctum (auth:sanctum).
|
| ¿Cómo probar?
|   GET  /api/clients     → Lista de todos los clientes
|   GET  /api/clients/1   → Cliente con ID = 1
|
| ¿Por qué GET?
|   Porque solo estamos consultando datos (API de solo lectura).
|   POST/PUT/DELETE se agregan si el proyecto lo requiere.
|
*/

// GET /api/clients → Retorna TODOS los clientes en JSON
Route::get('/clients', [ClientController::class, 'index']);

// GET /api/clients/{id} → Retorna UN cliente en JSON
Route::get('/clients/{id}', [ClientController::class, 'show']);
