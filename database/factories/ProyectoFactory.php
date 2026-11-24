<?php

namespace Database\Factories;

use App\Models\Proyecto;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Proyecto>
 */
class ProyectoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Proyecto::class;
    public function definition(): array
    {
        return [
            //
            'user_id' => User::factory(),
            'nombre' => fake()->sentence(3),
            'color' => fake()->hexColor(),
        ];
    }
}
