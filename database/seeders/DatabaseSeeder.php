<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Medecin;     // Pour le modèle Medecin
use App\Models\Specialite;  // Pour le modèle Specialite
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
     $this->call([RoleSeeder::class, SpecialiteSeeder::class, DemoUsersSeeder::class]);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
