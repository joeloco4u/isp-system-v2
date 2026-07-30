<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientRequest extends FormRequest
{
    /**
     * authorize(): Determina si el usuario tiene permiso para hacer esta solicitud.
     * 
     * Por ahora retornamos true porque la autorización más fina
     * la manejaremos con Policies y Middleware más adelante.
     * Si retornamos false, Laravel devuelve automáticamente un error 403.
     */
    public function authorize(): bool
    {
        // true = todos los usuarios autenticados pueden usar este Request
        return true;
    }

    /**
     * rules(): Aquí se definen TODAS las reglas de validación.
     *
     * Ventaja: El controlador queda limpio y las reglas están centralizadas.
     * Si otro método o controlador necesita las mismas reglas, solo reutiliza esta clase.
     */
    public function rules(): array
    {
        return [
            // 'dni' es obligatorio y debe ser único en la tabla 'clients'
            'dni' => 'required|unique:clients,dni',

            // 'names' y 'lastnames' son obligatorios (string de texto)
            'names'    => 'required|string|max:255',
            'lastnames' => 'required|string|max:255',

            // 'address' es obligatorio
            'address' => 'required|string|max:500',

            // 'phone' es obligatorio, pero permitimos que tenga guiones, espacios, etc.
            'phone' => 'required|string|max:20',

            // 'email' es obligatorio, debe tener formato email y ser único
            'email' => 'required|email|unique:clients,email',

            // 'status' es obligatorio y solo acepta 'active' o 'inactive'
            'status' => 'required|in:active,inactive',
        ];
    }

    /**
     * messages(): Personaliza los mensajes de error (opcional pero buena práctica).
     * Los mensajes deben ser claros para que el usuario entienda qué corrigió mal.
     */
    public function messages(): array
    {
        return [
            'dni.required'    => 'El DNI es obligatorio.',
            'dni.unique'      => 'Este DNI ya está registrado.',
            'names.required'  => 'El nombre es obligatorio.',
            'email.required'  => 'El correo electrónico es obligatorio.',
            'email.email'     => 'Debes ingresar un correo válido.',
            'email.unique'    => 'Este correo ya está registrado.',
            'status.in'       => 'El estado debe ser "active" o "inactive".',
        ];
    }
}
