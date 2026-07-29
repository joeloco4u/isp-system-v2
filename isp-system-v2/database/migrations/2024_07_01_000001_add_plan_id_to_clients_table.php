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
        // Modificamos la tabla "clients" que ya existe
        Schema::table('clients', function (Blueprint $table) {

            // === EXPLICACIÓN: foreignId() ===
            // foreignId() crea una columna "plan_id" del tipo BIGINT sin signo
            // que se usará como CLAVE FORÁNEA (foreign key).
            // El ->constrained() le dice a Laravel:
            // "esta columna apunta a la columna 'id' de la tabla 'plans'"
            // ->nullable() permite que un cliente NO tenga plan (por si acaso)
            // ->cascadeOnDelete(): si borramos un plan, los clientes de ese plan se borran automáticamente
            $table->foreignId('plan_id')->nullable()->constrained()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            // Para deshacer: primero borramos la relación foránea y luego la columna
            $table->dropForeign(['plan_id']);
            $table->dropColumn('plan_id');
        });
    }
};
