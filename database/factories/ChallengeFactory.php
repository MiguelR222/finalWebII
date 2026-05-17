<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChallengeFactory extends Factory
{
    public function definition(): array
    {
        $categories  = ['habits', 'fitness', 'productivity', 'reading', 'savings', 'other'];
        $difficulties = ['easy', 'medium', 'hard'];
        $targetDays  = $this->faker->randomElement([7, 14, 21, 30, 60, 90]);
        $startDate   = $this->faker->dateTimeBetween('-60 days', '-5 days');

        $titles = [
            '30 días sin refresco',
            'Leer 20 minutos diarios',
            'Ir al gimnasio 5 veces por semana',
            'Meditar 10 minutos cada mañana',
            'Ahorrar $50 pesos diarios',
            'Aprender inglés 15 min al día',
            'No revisar redes sociales antes de las 9am',
            'Correr 3km cada día',
            'Dormir 8 horas diarias',
            'Escribir en diario personal',
            'No comer comida chatarra',
            'Beber 2 litros de agua al día',
            'Hacer 50 sentadillas diarias',
            'Leer un libro completo',
            'Practicar guitarra 20 minutos',
        ];

        return [
            'user_id'        => User::factory(),
            'title'          => $this->faker->randomElement($titles),
            'description'    => $this->faker->optional()->sentence(12),
            'category'       => $this->faker->randomElement($categories),
            'difficulty'     => $this->faker->randomElement($difficulties),
            'target_days'    => $targetDays,
            'current_streak' => $this->faker->numberBetween(0, 10),
            'is_completed'   => $this->faker->boolean(20),
            'start_date'     => $startDate,
            'end_date'       => (clone $startDate)->modify("+{$targetDays} days"),
        ];
    }
}