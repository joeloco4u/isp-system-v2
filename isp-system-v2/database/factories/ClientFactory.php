<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
{
    // Le decimos al Factory qué modelo va a crear
    protected $model = Client::class;

    /**
     * Define the model's default state.
     *
     * El método definition() devuelve un arreglo con valores por defecto
     * para cada columna de la tabla "clients".
     *
     * fake() es un helper de Laravel que usa la librería FakerPHP.
     * FakerPHP genera datos falsos pero realistas para pruebas.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // bothify: reemplaza # por dígitos aleatorios. Ej: "V-123456789"
            'dni'      => fake()->unique()->bothify('V-##########'),

            // firstName(): nombre aleatorio
            'names'    => fake()->firstName(),

            // lastName(): apellido aleatorio
            'lastnames' => fake()->lastName(),

            // address(): dirección callejera realista
            'address'  => fake()->address(),

            // phoneNumber(): número de teléfono aleatorio
            'phone'    => fake()->phoneNumber(),

            // safeEmail(): email seguro y único (no se repite)
            'email'    => fake()->unique()->safeEmail(),

            // randomElement: escoge un valor al azar del arreglo que le pasamos
            'status'   => fake()->randomElement(['active', 'inactive']),

            // numberBetween: genera un número aleatorio entre el mínimo y el máximo
            // Esto asigna un plan_id del 1 al 3 (debe haber planes creados antes)
            'plan_id'  => fake()->numberBetween(1, 3),
        ];
    }
}
