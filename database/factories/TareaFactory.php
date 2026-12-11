<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class TareaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'proyecto_id' => \App\Models\Proyecto::factory(),
            'user_id' => \App\Models\User::factory(),
            'titulo' => fake()->sentence(3),
            'descripcion' => fake()->paragraph(),
            'completada' => fake()->boolean(),
            'prioridad' => fake()->randomElement(['baja', 'media', 'alta']),
            'fecha_vencimiento' => fake()->dateTimeBetween('now', '+1 month'),
            'fecha_creacion' => fake()->dateTimeBetween('-1 month', 'now'),


        ];
    }
}
