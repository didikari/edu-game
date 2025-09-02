<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Classroom;
use Illuminate\Support\Facades\Hash;

class InitialDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@edu-game.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Assign admin role
        $admin->assignRole('admin');

        // Create sample guru user
        $guru = User::create([
            'name' => 'Guru Sample',
            'email' => 'guru@edu-game.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);

        // Assign guru role
        $guru->assignRole('guru');

        // Create sample classrooms
        $classrooms = [
            ['name' => 'Kelas 1A', 'level' => 'SD1', 'school_name' => 'SD Negeri 1'],
            ['name' => 'Kelas 1B', 'level' => 'SD1', 'school_name' => 'SD Negeri 1'],
            ['name' => 'Kelas 2A', 'level' => 'SD2', 'school_name' => 'SD Negeri 1'],
            ['name' => 'Kelas 2B', 'level' => 'SD2', 'school_name' => 'SD Negeri 1'],
            ['name' => 'Kelas 3A', 'level' => 'SD3', 'school_name' => 'SD Negeri 1'],
            ['name' => 'Kelas 3B', 'level' => 'SD3', 'school_name' => 'SD Negeri 1'],
            ['name' => 'Kelas 4A', 'level' => 'SD4', 'school_name' => 'SD Negeri 1'],
            ['name' => 'Kelas 4B', 'level' => 'SD4', 'school_name' => 'SD Negeri 1'],
            ['name' => 'Kelas 5A', 'level' => 'SD5', 'school_name' => 'SD Negeri 1'],
            ['name' => 'Kelas 5B', 'level' => 'SD5', 'school_name' => 'SD Negeri 1'],
            ['name' => 'Kelas 6A', 'level' => 'SD6', 'school_name' => 'SD Negeri 1'],
            ['name' => 'Kelas 6B', 'level' => 'SD6', 'school_name' => 'SD Negeri 1'],
        ];

        foreach ($classrooms as $classroom) {
            Classroom::create($classroom);
        }
    }
}
