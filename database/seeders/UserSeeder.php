<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'     => 'Administrador',
            'email'    => 'admin@challengetracker.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Usuarios normales
        User::create([
            'name'     => 'María García',
            'email'    => 'maria@example.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);

        User::create([
            'name'     => 'Carlos López',
            'email'    => 'carlos@example.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);
    }
}