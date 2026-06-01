<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Challenge extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category',
        'difficulty',
        'target_days',
        'current_streak',
        'is_completed',
        'start_date',
        'end_date',
    ];

    protected $casts = [
        'start_date'   => 'date',
        'end_date'     => 'date',
        'is_completed' => 'boolean',
    ];

    // ── Relaciones ───────────────────────────────────────────
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function progressEntries()
    {
        return $this->hasMany(ProgressEntry::class);
    }

    public function scopeVisibleTo($query, User $user)
    {
        if ($user->isAdmin()) {
            return $query;
        }

        return $query->where('user_id', $user->id);
    }

    // ── Accessors / helpers ──────────────────────────────────
    public function getProgressPercentageAttribute(): float
    {
        if ($this->target_days === 0) {
            return 0;
        }

        $days = $this->completed_days;

        return min(100, round(($days / $this->target_days) * 100, 1));
    }

    public function getCompletedDaysAttribute(): int
    {
        if (array_key_exists('completed_entries_count', $this->attributes)) {
            return (int) $this->attributes['completed_entries_count'];
        }

        return $this->progressEntries()->where('completed', true)->count();
    }

    public function todayLogged(): bool
    {
        return $this->progressEntries()
            ->where('progress_date', today()->toDateString())
            ->exists();
    }

    public function refreshCurrentStreak(): void
    {
        $entries = $this->progressEntries()
            ->where('completed', true)
            ->orderBy('progress_date', 'desc')
            ->pluck('progress_date');

        $streak = 0;
        $expected = today();

        foreach ($entries as $date) {
            $entryDay = Carbon::parse($date)->toDateString();

            if ($entryDay === $expected->toDateString()) {
                $streak++;
                $expected = $expected->subDay();
            } else {
                break;
            }
        }

        $this->update(['current_streak' => $streak]);
    }

    public function refreshCompletionStatus(): void
    {
        $completedDays = $this->progressEntries()->where('completed', true)->count();

        $this->update([
            'is_completed' => $completedDays >= $this->target_days,
        ]);
    }

    public function getStatusKeyAttribute(): string
    {
        if ($this->is_completed) {
            return 'completed';
        }

        $endDate = $this->end_date;
        $ended = $endDate && $endDate->lt(today());

        if (! $ended) {
            return 'ongoing';
        }

        $totalEntries = (int) ($this->progress_entries_count ?? $this->progressEntries()->count());

        return $totalEntries === 0 ? 'abandoned' : 'failed';
    }

    public function getStatusLabelAttribute(): string
    {
        $labels = [
            'completed' => 'Completado',
            'ongoing' => 'En progreso',
            'failed' => 'Fallido',
            'abandoned' => 'Abandonado',
        ];

        return $labels[$this->status_key] ?? 'En progreso';
    }

    public function getStatusVariantAttribute(): string
    {
        $variants = [
            'completed' => 'success',
            'ongoing' => 'info',
            'failed' => 'danger',
            'abandoned' => 'warning',
        ];

        return $variants[$this->status_key] ?? 'info';
    }

    public function getLastProgressDateAttribute(): ?Carbon
    {
        $date = $this->attributes['progress_entries_max_progress_date'] ?? null;

        return $date ? Carbon::parse($date) : null;
    }

    // Etiquetas legibles
    public static function categories(): array
    {
        return [
            'habits'       => 'Hábitos',
            'fitness'      => 'Fitness',
            'productivity' => 'Productividad',
            'reading'      => 'Lectura',
            'savings'      => 'Ahorro',
            'other'        => 'Otro',
        ];
    }

    public static function difficulties(): array
    {
        return [
            'easy'   => 'Fácil',
            'medium' => 'Medio',
            'hard'   => 'Difícil',
        ];
    }
}