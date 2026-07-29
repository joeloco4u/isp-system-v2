<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends Model
{
    // $fillable: los campos que se pueden llenar mediante asignación masiva
    // (create, update). Todo lo que NO esté aquí, Laravel lo ignorará.
    protected $fillable = [
        'name',
        'price',
    ];

    /**
     * RELACIÓN MUCHOS A MUCHOS: clients()
     *
     * Un servicio adicional puede estar contratado por MUCHOS clientes.
     * belongsToMany busca automáticamente la tabla pivote "client_service"
     * usando los nombres en singular en orden alfabético: client y service.
     *
     * Ejemplo de uso:
     *   $service = Service::find(1);
     *   $service->clients;  // Colección de todos los clientes que tienen este servicio
     */
    public function clients(): BelongsToMany
    {
        // belongsToMany(Clase_destino, nombre_tabla_pivote, fk_local, fk_foránea)
        // Parámetros: 
        //   1. Modelo relacionado (Client::class)
        //   2. Nombre de la tabla pivote (opcional, Laravel lo infiere como "client_service")
        //   3. Foreign key del modelo actual en la tabla pivote ("service_id")
        //   4. Foreign key del otro modelo en la tabla pivote ("client_id")
        return $this->belongsToMany(Client::class, 'client_service', 'service_id', 'client_id');
    }
}
