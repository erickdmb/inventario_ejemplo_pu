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
        $this->call(CategoriaSeeder::class);

        if (app()->environment('local')) {
            User::factory()->create([
                'name' => 'Usuario de prueba',
                'email' => 'test@example.com',
            ]);
        }
    }
}
