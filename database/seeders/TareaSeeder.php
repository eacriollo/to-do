<?php

namespace Database\Seeders;

use App\Models\Tarea;
use App\MOdels\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TareaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $user = User::where(
            'email', 'andres@info.com'
        )->firstOrFail();

        $proyecto = $user->proyectos()->firstOrFail();

        Tarea::factory()->count(10)->create([
            'user_id' => $user->id,
            'proyecto_id' => $proyecto->id,
        ]);

    }
}
