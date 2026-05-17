<?php

namespace App\Http\Controllers;

use App\Models\Challenge;
use App\Models\ProgressEntry;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $challengeQuery = Challenge::query()
            ->visibleTo($user)
            ->withCount([
                'progressEntries as completed_entries_count' => fn($q) => $q->where('completed', true),
            ]);

        if ($user->isAdmin()) {
            $challengeQuery->with('user');
        }

        $challenges = $challengeQuery->latest()->get();

        $totalChallenges = $challenges->count();
        $completedChallenges = $challenges->where('is_completed', true)->count();
        $completionRate = $totalChallenges > 0
            ? (int) round(($completedChallenges / $totalChallenges) * 100)
            : 0;

        $stats = [
            'total'            => $totalChallenges,
            'active'           => $challenges->where('is_completed', false)->count(),
            'completed'        => $completedChallenges,
            'active_streak'    => $challenges->max('current_streak') ?? 0,
            'completion_rate'  => $completionRate,
        ];

        $categoryStats = $challenges
            ->groupBy('category')
            ->map(fn($group) => $group->count())
            ->sortDesc();

        $startDate = now()->subDays(6)->startOfDay();
        $weeklyQuery = ProgressEntry::query()
            ->where('completed', true)
            ->whereDate('progress_date', '>=', $startDate->toDateString());

        if (!$user->isAdmin()) {
            $weeklyQuery->where('user_id', $user->id);
        }

        $weeklyCounts = $weeklyQuery->get()
            ->groupBy(fn($entry) => $entry->progress_date->format('Y-m-d'))
            ->map(fn($group) => $group->count());

        $weeklyProgress = collect(range(6, 0))->map(function ($offset) use ($weeklyCounts) {
            $date = now()->subDays($offset);
            $key = $date->toDateString();

            return [
                'label' => $date->format('D'),
                'count' => $weeklyCounts->get($key, 0),
            ];
        });

        $recentEntriesQuery = ProgressEntry::query()
            ->with(['challenge', 'user'])
            ->orderBy('progress_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(8);

        if (!$user->isAdmin()) {
            $recentEntriesQuery->where('user_id', $user->id);
        }

        $recentEntries = $recentEntriesQuery->get();

        return view('dashboard.index', compact(
            'challenges',
            'stats',
            'categoryStats',
            'weeklyProgress',
            'recentEntries'
        ));
    }
}