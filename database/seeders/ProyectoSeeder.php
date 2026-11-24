<?php

namespace Database\Seeders;

use App\Models\Proyecto;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProyectoSeeder extends Seeder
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

        Proyecto::factory()->count(5)->create([
            'user_id' => $user->id,
        ]);


    }
}
