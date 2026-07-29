<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// Importamos TODOS los modelos que vamos a usar
use App\Models\Client;
use App\Models\Plan;
use App\Models\Service;
use App\Models\Employee;
use App\Models\Invoice;
use App\Models\User;

// Carbon para manejar fechas fácilmente
use Carbon\Carbon;

// Str para generar strings aleatorios (para números de factura)
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Este método se ejecuta cuando corremos:
     *   php artisan db:seed
     *
     * O automáticamente al hacer:
     *   php artisan migrate:fresh --seed
     */
    public function run(): void
    {
        // =============================================
        // PASO 1: Crear los Planes (base del sistema)
        // =============================================
        // Necesitamos 3 planes para que el factory de Client
        // pueda asignar plan_id del 1 al 3.
        Plan::create(['name' => 'FIBRA 100',  'speed' => 100,  'monthly_price' => 29.99,  'description' => 'Plan básico de fibra óptica']);
        Plan::create(['name' => 'FIBRA PRO',  'speed' => 500,  'monthly_price' => 49.99,  'description' => 'Alta velocidad simétrica']);
        Plan::create(['name' => 'FIBRA MAX',  'speed' => 1000, 'monthly_price' => 79.99,  'description' => 'Velocidad extrema para gamers']);

        // =============================================
        // PASO 2: Crear Servicios Adicionales
        // =============================================
        // Los servicios se asignarán a los clientes más adelante
        // mediante la relación muchos a muchos (tabla pivote client_service)
        Service::create(['name' => 'Instalación',     'price' => 25.00]);
        Service::create(['name' => 'Mudanza',          'price' => 15.00]);
        Service::create(['name' => 'Reparación',       'price' => 10.00]);
        Service::create(['name' => 'Cambio de equipo', 'price' => 30.00]);

        // =============================================
        // PASO 3: Crear 1 "Super Admin" (manual)
        // =============================================
        // Creamos manualmente el usuario administrador del sistema
        User::create([
            'name'     => 'Super Admin',
            'email'    => 'admin@isp.com',
            'password' => bcrypt('admin123'),   // bcrypt cifra la contraseña
        ]);

        // =============================================
        // PASO 4: Crear 3 Técnicos (manual)
        // =============================================
        // Los técnicos son los empleados que atienden tickets de soporte
        Employee::create([
            'identification' => 'TEC-001',
            'full_name'      => 'Roberto Sánchez',
            'position'       => 'Soporte Nivel 2',
            'phone'          => '0412-1112233',
            'coverage_zone'  => 'Zona Norte',
        ]);

        Employee::create([
            'identification' => 'TEC-002',
            'full_name'      => 'María González',
            'position'       => 'Soporte Nivel 1',
            'phone'          => '0412-4445566',
            'coverage_zone'  => 'Zona Sur',
        ]);

        Employee::create([
            'identification' => 'TEC-003',
            'full_name'      => 'José Rodríguez',
            'position'       => 'Soporte Nivel 3',
            'phone'          => '0412-7778899',
            'coverage_zone'  => 'Zona Este',
        ]);

        // =============================================
        // PASO 5: Crear 50 Clientes con Factory
        // =============================================
        //
        // Client::factory(50)->create() hace lo siguiente:
        //   1. Busca el ClientFactory en database/factories/ClientFactory.php
        //   2. Ejecuta el método definition() de ese factory 50 veces
        //   3. Cada vez, genera datos falsos con FakerPHP
        //   4. Inserta los 50 registros en la tabla "clients" de una sola vez
        //      (usa insert masivo por eficiencia)
        //   5. Devuelve una Colección con los 50 modelos Client creados
        //
        $clients = Client::factory(50)->create();

        // =============================================
        // PASO 6: Asignar servicios y crear facturas
        // =============================================
        //
        // Recorremos los 50 clientes UNO POR UNO usando foreach.
        // Para CADA cliente:
        //   - Le asignamos 1 servicio adicional al azar
        //   - Le creamos 1 factura básica
        //
        foreach ($clients as $client) {

            // ---------------------------------------------------------
            // 6a: Asignar 1 servicio al azar
            // ---------------------------------------------------------
            //
            // Service::inRandomOrder()->first() obtiene 1 servicio aleatorio
            //   Ej: podría ser "Mudanza" o "Reparación", etc.
            //
            // $client->services()->attach(...) es el método para agregar
            // una relación en la tabla pivote "client_service".
            //
            // attach() recibe el ID del servicio y hace:
            //   INSERT INTO client_service (client_id, service_id) VALUES ($client->id, X)
            //
            // Es como decir: "Conecta este cliente con este servicio en la tabla pivote"
            //
            $randomService = Service::inRandomOrder()->first();
            $randomServiceId = $randomService->id;  // Obtenemos el ID del servicio aleatorio

            // attach() inserta en la tabla pivote "client_service"
            // No importa si otros clientes tienen el mismo servicio
            // (por eso se llama muchos a muchos)
            $client->services()->attach($randomServiceId);

            // ---------------------------------------------------------
            // 6b: Crear 1 factura básica estática
            // ---------------------------------------------------------
            //
            // Creamos una factura para este cliente usando datos fijos.
            // La factura queda en estado "pending" (pendiente de pago).
            //
            Invoice::create([
                // Generamos un número único con el ID del cliente + aleatorio
                'invoice_number' => 'FAC-' . $client->id . '-' . Str::random(6),

                // ID del cliente al que pertenece esta factura
                'client_id' => $client->id,

                // Plan del cliente (lo tomamos del plan_id que le asignó el factory)
                'plan_id' => $client->plan_id,

                // Monto fijo de ejemplo (en un sistema real se calcularía)
                'amount' => 49.99,

                // Fecha de emisión: hoy
                'issue_date' => Carbon::now(),

                // Fecha de vencimiento: 30 días después
                'due_date' => Carbon::now()->addDays(30),

                // Estado: pendiente
                'status' => 'pending',
            ]);
        }
    }
}
