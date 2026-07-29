<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Client extends Model
{
    // === TRAITS (o "rasgos") ===
    //
    // HasFactory: permite usar Client::factory() para crear registros de prueba
    // SoftDeletes: activa el borrado lógico en este modelo
    use HasFactory, SoftDeletes;

    // $fillable: los únicos campos que se pueden asignar masivamente
    // (con create() o update()). Protege contra asignación masiva maliciosa.
    protected $fillable = [
        'dni',
        'names',
        'lastnames',
        'address',
        'phone',
        'email',
        'status',
        'plan_id',          // Agregamos plan_id porque cada cliente tiene un plan
    ];

    // =============================================
    // RELACIONES (El corazón de Eloquent)
    // =============================================

    /**
     * Un cliente tiene MUCHOS dispositivos (relación 1 a N).
     * Ej: Un cliente puede tener un router y un decodificador.
     */
    public function devices(): HasMany
    {
        return $this->hasMany(Device::class);
    }

    /**
     * Un cliente tiene MUCHOS tickets de soporte.
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Un cliente tiene MUCHAS facturas.
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Un cliente tiene UN plan (relación inversa de 1 a N).
     * belongsTo significa "pertenece a" - cada cliente pertenece a un plan.
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    /**
     * RELACIÓN MUCHOS A MUCHOS: services()
     *
     * Un cliente puede contratar MUCHOS servicios adicionales.
     * Y un servicio adicional puede ser contratado por MUCHOS clientes.
     *
     * Laravel busca la tabla pivote "client_service" automáticamente.
     *
     * ¿Cómo se usa?
     *   $cliente = Client::find(1);
     *   $cliente->services;        // Trae TODOS los servicios del cliente
     *   $cliente->services()->attach(1);  // Asigna el servicio ID=1 al cliente
     *   $cliente->services()->detach(1);  // Quita el servicio ID=1 del cliente
     *   $cliente->services()->sync([1,2]); // Deja SOLO los servicios 1 y 2
     */
    public function services(): BelongsToMany
    {
        // belongsToMany necesita: modelo_destino, tabla_pivote, fk_local, fk_foránea
        return $this->belongsToMany(Service::class, 'client_service', 'client_id', 'service_id');
    }
}
