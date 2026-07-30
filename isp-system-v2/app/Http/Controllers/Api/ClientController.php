<?php

namespace App\Http\Controllers\Api;

use App\Models\Client;
use App\Http\Resources\ClientResource;
use App\Http\Controllers\Controller;

/**
 * CONTROLADOR API DE CLIENTES
 * ============================
 *
 * Este controlador solo tiene 2 métodos (index y show).
 * No crea, edita ni elimina — solo CONSULTA (GET).
 *
 * ¿Por qué está en el namespace "Api"?
 * Para separar los controladores web de los controladores API.
 * Los controladores web (ClientController) devuelven VISTAS (Blade).
 * Los controladores API (Api\ClientController) devuelven JSON.
 */
class ClientController extends Controller
{
    /**
     * index(): Devuelve TODOS los clientes.
     *
     * Client::all()         → trae todos los registros de la tabla clients
     * ClientResource::collection() → transforma CADA cliente usando ClientResource
     *
     * El resultado es un JSON así:
     * {
     *   "data": [
     *     { "id": 1, "dni": "...", "nombre_completo": "...", ... },
     *     { "id": 2, "dni": "...", "nombre_completo": "...", ... }
     *   ]
     * }
     *
     * Laravel Resources automáticamente envuelven la colección en {"data": [...]}
     * para seguir el estándar JSON:API.
     */
    public function index()
    {
        // Obtener todos los clientes de la base de datos
        $clientes = Client::all();

        // Transformar cada cliente con ClientResource y devolver JSON
        return ClientResource::collection($clientes);
    }

    /**
     * show($id): Devuelve UN SOLO cliente por su ID.
     *
     * Client::findOrFail($id) → busca el cliente por ID.
     *   Si NO existe, Laravel devuelve automáticamente un error 404.
     *
     * new ClientResource($cliente) → transforma UN SOLO cliente.
     *   El JSON se ve así:
     * {
     *   "data": {
     *     "id": 1,
     *     "dni": "...",
     *     "nombre_completo": "...",
     *     ...
     *   }
     * }
     */
    public function show($id)
    {
        // Buscar el cliente por su ID (o fallar con 404)
        $cliente = Client::findOrFail($id);

        // Transformar y devolver el cliente como JSON
        return new ClientResource($cliente);
    }
}
