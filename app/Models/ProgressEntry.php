<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgressEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'challenge_id',
        'user_id',
        'progress_date',
        'notes',
        'completed',
    ];

    protected $casts = [
        'progress_date' => 'date',
        'completed'     => 'boolean',
    ];

    // ── Relaciones ───────────────────────────────────────────
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function challenge()
    {
        return $this->belongsTo(Challenge::class);
    }
}