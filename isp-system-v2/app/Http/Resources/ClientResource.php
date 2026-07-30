<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * CLIENTRESOURCE (API Resource)
 * ==============================
 *
 * ¿Qué es un API Resource?
 * Es una "capa de transformación" que convierte el modelo (Client)
 * en un JSON limpio y controlado.
 *
 * ¿Por qué NO devolver el modelo directamente?
 * -------------------------------------------------
 * Si hiciéramos "return Client::all()", Laravel devolvería
 * TODOS los campos de la base de datos, incluyendo:
 *   - created_at, updated_at, deleted_at (fechas internas)
 *   - Campos que no le interesan al frontend/App
 *
 * Con Resource CONTROLAMOS exactamente qué campos salen en el JSON.
 * Es como un "portero" que dice: "Esto sí puedes verlo, esto no".
 */
class ClientResource extends JsonResource
{
    /**
     * toArray(): Define la estructura del JSON de salida.
     *
     * $this → hace referencia al modelo Client que estamos transformando.
     *
     * Solo devolvemos los campos que necesita el frontend/App:
     *   id, dni, nombre_completo, email, status, plan_id
     */
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'dni'             => $this->dni,
            // Concatenamos names + lastnames para enviar el nombre completo
            'nombre_completo' => $this->names . ' ' . $this->lastnames,
            'email'           => $this->email,
            'status'          => $this->status,
            'plan_id'         => $this->plan_id,
        ];
    }
}
