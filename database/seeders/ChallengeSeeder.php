<?php

namespace Database\Seeders;

use App\Models\Challenge;
use App\Models\User;
use Illuminate\Database\Seeder;

class ChallengeSeeder extends Seeder
{
    public function run(): void
    {
        $maria  = User::where('email', 'maria@example.com')->first();
        $carlos = User::where('email', 'carlos@example.com')->first();

        $challenges = [
            [
                'user_id'     => $maria->id,
                'title'       => '30 días sin refresco',
                'description' => 'Eliminar el refresco de mi dieta completamente durante 30 días.',
                'category'    => 'habits',
                'difficulty'  => 'medium',
                'target_days' => 30,
                'start_date'  => now()->subDays(10),
                'end_date'    => now()->addDays(19),
            ],
            [
                'user_id'     => $maria->id,
                'title'       => 'Leer 20 minutos diarios',
                'description' => 'Leer antes de dormir para mejorar el hábito de lectura.',
                'category'    => 'reading',
                'difficulty'  => 'easy',
                'target_days' => 21,
                'start_date'  => now()->subDays(5),
                'end_date'    => now()->addDays(15),
            ],
            [
                'user_id'     => $maria->id,
                'title'       => 'Meditar cada mañana',
                'description' => '10 minutos de meditación guiada al despertar.',
                'category'    => 'habits',
                'difficulty'  => 'easy',
                'target_days' => 14,
                'start_date'  => now()->subDays(3),
                'end_date'    => now()->addDays(10),
            ],
            [
                'user_id'     => $maria->id,
                'title'       => 'Ahorrar $50 diarios',
                'description' => 'Guardar al menos $50 pesos al día en alcancía.',
                'category'    => 'savings',
                'difficulty'  => 'medium',
                'target_days' => 60,
                'start_date'  => now()->subDays(20),
                'end_date'    => now()->addDays(39),
            ],
            [
                'user_id'     => $carlos->id,
                'title'       => 'Ir al gimnasio 5 días por semana',
                'description' => 'Rutina de fuerza de lunes a viernes.',
                'category'    => 'fitness',
                'difficulty'  => 'hard',
                'target_days' => 30,
                'start_date'  => now()->subDays(8),
                'end_date'    => now()->addDays(21),
            ],
            [
                'user_id'     => $carlos->id,
                'title'       => 'Correr 3km diarios',
                'description' => 'Salir a correr al parque cada mañana.',
                'category'    => 'fitness',
                'difficulty'  => 'medium',
                'target_days' => 21,
                'start_date'  => now()->subDays(7),
                'end_date'    => now()->addDays(13),
            ],
            [
                'user_id'     => $carlos->id,
                'title'       => 'No ver Netflix entre semana',
                'description' => 'Evitar Netflix de lunes a viernes para ser más productivo.',
                'category'    => 'productivity',
                'difficulty'  => 'hard',
                'target_days' => 30,
                'start_date'  => now()->subDays(15),
                'end_date'    => now()->addDays(14),
            ],
            [
                'user_id'     => $carlos->id,
                'title'       => 'Aprender inglés 15 minutos al día',
                'description' => 'Usar Duolingo o aplicación de inglés cada día.',
                'category'    => 'productivity',
                'difficulty'  => 'easy',
                'target_days' => 90,
                'start_date'  => now()->subDays(30),
                'end_date'    => now()->addDays(59),
            ],
            [
                'user_id'     => $maria->id,
                'title'       => 'Beber 2 litros de agua',
                'description' => 'Mantenerme bien hidratada durante el día.',
                'category'    => 'habits',
                'difficulty'  => 'easy',
                'target_days' => 14,
                'is_completed'=> true,
                'start_date'  => now()->subDays(20),
                'end_date'    => now()->subDays(6),
            ],
            [
                'user_id'     => $carlos->id,
                'title'       => 'Dormir 8 horas',
                'description' => 'Respetar horario de sueño y descanso.',
                'category'    => 'habits',
                'difficulty'  => 'medium',
                'target_days' => 30,
                'start_date'  => now()->subDays(2),
                'end_date'    => now()->addDays(27),
            ],
        ];

        foreach ($challenges as $data) {
            Challenge::create(array_merge([
                'current_streak' => 0,
                'is_completed'   => false,
            ], $data));
        }
    }
}