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
        // Creamos la tabla "services" para los Servicios Adicionales
        // Ejemplos de servicios adicionales: "Instalación", "Mudanza", "Reparación", etc.
        Schema::create('services', function (Blueprint $table) {

            // Columna ID autoincremental (primary key)
            $table->id();

            // Nombre del servicio: "Instalación", "Mudanza", etc.
            $table->string('name');

            // Precio del servicio adicional (decimal con 10 dígitos totales, 2 decimales)
            $table->decimal('price', 10, 2);

            // created_at y updated_at (los timestamps de Laravel)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
