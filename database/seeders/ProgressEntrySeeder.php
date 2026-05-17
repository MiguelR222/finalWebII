<?php

namespace Database\Seeders;

use App\Models\Challenge;
use App\Models\ProgressEntry;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ProgressEntrySeeder extends Seeder
{
    public function run(): void
    {
        $challenges = Challenge::all();

        foreach ($challenges as $challenge) {
            // Generar entre 3 y 8 entradas por reto en días distintos
            $daysBack = min(7, (int) now()->diffInDays($challenge->start_date));
            $dates    = collect(range(1, $daysBack))
                ->map(fn($d) => now()->subDays($d)->toDateString())
                ->unique()
                ->take(rand(3, min(8, $daysBack)));

            foreach ($dates as $date) {
                // Evitar duplicados
                $exists = ProgressEntry::where('challenge_id', $challenge->id)
                    ->where('progress_date', $date)
                    ->exists();

                if (!$exists) {
                    ProgressEntry::create([
                        'challenge_id'  => $challenge->id,
                        'user_id'       => $challenge->user_id,
                        'progress_date' => $date,
                        'completed'     => rand(0, 4) > 0, // 80% probabilidad de completado
                        'notes'         => rand(0, 1) ? fake()->sentence() : null,
                    ]);
                }
            }
        }
    }
}