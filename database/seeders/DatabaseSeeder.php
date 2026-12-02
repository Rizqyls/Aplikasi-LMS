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

        User::factory()->createMany([
            [
                'nomor_induk' => '12345',
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => bcrypt('password'),
                'role' => 'mahasiswa',
                'program_studi' => 'Teknik Informatika',
                'is_active' => true,
            ],
            [
                'nomor_induk' => '67890',
                'name' => 'Dosen User',
                'email' => 'dosen@example.com',
                'password' => bcrypt('password'),
                'role' => 'dosen',
                'program_studi' => 'Teknik Informatika',
                'is_active' => true,
            ],
            [
                'nomor_induk' => '54321',
                'name' => 'Tendik User',
                'email' => 'tendik@example.com',
                'password' => bcrypt('password'),
                'role' => 'tendik',
                'is_active' => true,
            ]
        ]);
    }
}
