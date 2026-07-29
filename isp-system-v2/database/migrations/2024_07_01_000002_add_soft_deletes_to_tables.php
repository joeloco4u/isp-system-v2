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
        //  SOFT DELETES (BORRADO LÓGICO) - ¿Qué es y cómo funciona?
        // ###############################################################
        //
        // En lugar de BORRAR físicamente un registro de la base de datos
        // (con DELETE), el borrado lógico solo lo "oculta".
        //
        // Laravel lo logra agregando una columna llamada "deleted_at"
        // a la tabla. Cuando esa columna tiene valor NULL → el registro
        // está "activo". Cuando tiene una fecha → está "borrado".
        //
        // Al hacer $cliente->delete(), Laravel NO ejecuta DELETE FROM,
        // sino que hace: UPDATE clients SET deleted_at = NOW() WHERE id = ...
        //
        // Luego, todas las consultas (SELECT) agregan automáticamente:
        // WHERE deleted_at IS NULL
        // para que los registros "borrados" no aparezcan.

        // Agregamos la columna deleted_at a la tabla "clients"
        Schema::table('clients', function (Blueprint $table) {
            // softDeletes() crea una columna "deleted_at" de tipo TIMESTAMP,nullable
            $table->softDeletes();
        });

        // Agregamos la columna deleted_at a la tabla "tickets"
        Schema::table('tickets', function (Blueprint $table) {
            $table->softDeletes();
        });

        // Agregamos la columna deleted_at a la tabla "invoices"
        Schema::table('invoices', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // dropSoftDeletes() elimina la columna deleted_at
        Schema::table('clients', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
