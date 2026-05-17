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
        User::updateOrCreate([
            'email' => 'admin@challengetracker.com',
        ], [
            'name'     => 'Administrador',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Usuarios normales
        User::updateOrCreate([
            'email' => 'maria@example.com',
        ], [
            'name'     => 'María García',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);

        User::updateOrCreate([
            'email' => 'carlos@example.com',
        ], [
            'name'     => 'Carlos López',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);
    }
}