<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Manila barangays first
        $this->call([
            ManilaBarangaySeeder::class,
        ]);

        // Create test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Seed sample inhabitants for Barangay 1
        $this->call([
            SampleInhabitantSeeder::class,
        ]);

        // Seed sample programs
        $this->call([
            SampleProgramSeeder::class,
        ]);
    }
}
