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
        // Remove the test user creation since it's already in UserSeeder
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // Memanggil semua seeder secara berurutan
        $this->call([
            UserSeeder::class,
            FaktorRisikoSeeder::class,
            RisikoStuntingSeeder::class,
            FaktorRisikoStuntingSeeder::class,
            BalitaSeeder::class,
        ]);
    }
}