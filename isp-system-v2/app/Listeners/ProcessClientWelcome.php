<?php

namespace App\Listeners;

use App\Events\ClientCreated;
use App\Models\Invoice;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

/**
 * PROCESSCLIENTWELCOME (Listener / Job)
 * =====================================
 *
 * Este listener EJECUTA LAS TAREAS PESADAS después de crear un cliente:
 *   1. Simula el envío de un correo de bienvenida (sleep 3 segundos)
 *   2. Crea la primera factura del cliente
 *
 * Al implementar "ShouldQueue", Laravel NO ejecuta esto en la misma petición HTTP.
 * En lugar de eso, lo mete en la tabla "jobs" para que un trabajador
 * en segundo plano (queue:work) lo procese después.
 *
 * VENTAJA: La pantalla del usuario NO se congela esperando.
 * El controlador devuelve la respuesta al instante,
 * y el trabajo pesado ocurre detrás de escena.
 */
class ProcessClientWelcome implements ShouldQueue
{
    /**
     * Nombre de la conexión y cola (opcional).
     * Por defecto usa 'database' y 'default' (lo que está en .env)
     */
    public $connection = 'database';
    public $queue = 'default';

    /**
     * Handle: EL MÉTODO QUE SE EJECUTA EN SEGUNDO PLANO
     * ==================================================
     *
     * Laravel llama a este método cuando el trabajador (queue:work)
     * saca el trabajo de la cola.
     *
     * $event contiene el objeto ClientCreated con el $client dentro.
     */
    public function handle(ClientCreated $event): void
    {
        // === PASO 1: Simular envío de correo (tarda 3 segundos) ===
        //
        // sleep(3) detiene este proceso 3 segundos.
        // En la vida real, aquí conectarías con Mail::send() o una API externa.
        // Pero como es una simulación, solo esperamos y luego lo registramos en el log.
        sleep(3);

        // Guardamos en el log que el correo se "envió".
        // Laravel guarda esto en storage/logs/laravel.log.
        // Si MAIL_MAILER=log (como está en tu .env), también se ve allí.
        Log::info("Correo de bienvenida enviado a: " . $event->client->email);

        // === PASO 2: Crear la primera factura del cliente ===
        //
        // Invoice::create() inserta un registro en la tabla "invoices".
        // Usamos datos fijos (estáticos) para que sea fácil de entender.
        Invoice::create([
            'invoice_number' => 'INV-' . $event->client->id . '-001',
            'client_id'      => $event->client->id,
            'plan_id'        => $event->client->plan_id,
            'amount'         => 49.99,               // Precio fijo de ejemplo
            'issue_date'     => now(),                // Fecha de emisión: hoy
            'due_date'       => now()->addDays(30),   // Fecha de vencimiento: en 30 días
            'status'         => 'pending',            // Pendiente de pago
        ]);

        // Confirmamos en el log que la factura se creó
        Log::info("Primera factura creada para el cliente ID: " . $event->client->id);
    }
}
