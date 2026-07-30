<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * up(): Ejecuta la migración (agrega el campo role a la tabla users).
     *
     * ¿Por qué un campo role simple en lugar de tablas complejas?
     * Porque este sistema es para un ISP pequeño con 3 roles fijos:
     *   - 'admin'    => Dueño/supervisor (acceso total)
     *   - 'tecnico'  => Técnico de campo (acceso a tickets y clientes)
     *   - 'cliente'  => Cliente final (solo ve SUS propios datos)
     *
     * Con un string simple evitamos la complejidad de Spatie u otros paquetes.
     * Para un proyecto educativo es perfecto porque se entiende de un vistazo.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Agregamos el campo 'role' como string (varchar),
            // con valor por defecto 'cliente' para que los usuarios nuevos
            // sean clientes por defecto y no tengan acceso privilegiado.
            $table->string('role', 20)->default('cliente')->after('password');
        });
    }

    /**
     * down(): Revierte la migración (elimina el campo role).
     * Es buena práctica siempre implementar down() por si necesitamos
     * hacer rollback con "php artisan migrate:rollback".
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Eliminamos la columna que agregamos en up()
            $table->dropColumn('role');
        });
    }
};
