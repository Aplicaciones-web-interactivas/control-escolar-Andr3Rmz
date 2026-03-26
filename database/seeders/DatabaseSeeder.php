<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::updateOrCreate([
            'clave_institucional' => 'admin0001',
        ], [
            'name' => 'Andre Ramirez',
            'password' => 'admin123',
            'rol' => 'user',
            'is_active' => 1,
        ]);
    }
}
