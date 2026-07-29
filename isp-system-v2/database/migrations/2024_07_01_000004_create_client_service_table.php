<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // ###############################################################
        //  TABLA PIVOTE: client_service
        // ###############################################################
        //
        // ¿Por qué existe esta tabla?
        // Un cliente puede tener MUCHOS servicios adicionales (ej: Mudanza + Instalación)
        // Un servicio adicional puede pertenecer a MUCHOS clientes
        // Esta es una relación "Muchos a Muchos" y necesitamos una tabla intermedia
        // para conectarlos. Laravel, por convención, la llama con los nombres
        // en singular en orden alfabético: client_service
        //
        // Estructura de la tabla pivote:
        // - id: identificador único de la relación
        // - client_id: apunta al cliente
        // - service_id: apunta al servicio adicional
        // - timestamps: created_at y updated_at

        Schema::create('client_service', function (Blueprint $table) {
            $table->id();

            // client_id: clave foránea que apunta a la tabla "clients"
            // Si se borra el cliente, se borra la relación automáticamente (cascadeOnDelete)
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();

            // service_id: clave foránea que apunta a la tabla "services"
            // Si se borra el servicio, se borra la relación automáticamente
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_service');
    }
};
