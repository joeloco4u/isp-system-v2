<?php

namespace App\Events;

use App\Models\Client;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * CLIENTCREATED (Evento)
 * =======================
 *
 * Este evento se "dispara" (dispatch) justo después de crear un cliente.
 *
 * Su única misión es TRANSPORTAR el objeto $client
 * desde el controlador hasta el Listener (ProcessClientWelcome).
 *
 * Es como una caja que contiene al cliente recién creado.
 * El controlador mete al cliente en la caja, y el listener la recibe.
 */
class ClientCreated
{
    // Dispatchable: permite llamar a ClientCreated::dispatch($client)
    use Dispatchable;

    /**
     * $client se declara como público para que el Listener
     * pueda acceder a él directamente ($event->client).
     */
    public function __construct(
        public Client $client
    ) {
        // El simple hecho de escribir "public Client $client" en el constructor
        // ya asigna $this->client = $client automáticamente.
        // No necesitamos hacer nada más aquí.
    }
}
