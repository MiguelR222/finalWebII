<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Challenge;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAdminReports');

        return view('admin.reports.index', $this->buildReportData($request));
    }

    public function pdf(Request $request)
    {
        Gate::authorize('viewAdminReports');

        $data = $this->buildReportData($request);
        $data['generatedAt'] = now();

        $pdf = Pdf::loadView('admin.reports.pdf', $data)->setPaper('a4', 'landscape');

        return $pdf->download('reporte-admin-' . now()->format('Ymd-His') . '.pdf');
    }

    private function buildReportData(Request $request): array
    {
        $filters = [
            'q' => trim((string) $request->input('q', '')),
            'user_id' => $request->input('user_id'),
            'category' => $request->input('category'),
            'difficulty' => $request->input('difficulty'),
            'status' => $request->input('status'),
        ];

        $categories = Challenge::categories();
        $difficulties = Challenge::difficulties();
        $statusOptions = $this->statusOptions();

        $usersQuery = User::query()->orderBy('name');

        if (! empty($filters['user_id'])) {
            $usersQuery->whereKey($filters['user_id']);
        }

        if ($filters['q'] !== '') {
            $search = $filters['q'];
            $usersQuery->where(function (Builder $query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('challenges', function (Builder $challengeQuery) use ($search) {
                        $challengeQuery->where('title', 'like', "%{$search}%");
                    });
            });
        }

        $usersQuery->with(['challenges' => function (Relation $query) use ($filters) {
            $this->applyChallengeFilters($query, $filters);

            $query->withCount([
                    'progressEntries',
                    'progressEntries as completed_entries_count' => fn (Builder $q) => $q->where('completed', true),
                    'progressEntries as notes_entries_count' => fn (Builder $q) => $q->whereNotNull('notes')->where('notes', '!=', ''),
                ])
                ->withMax('progressEntries', 'progress_date')
                ->orderByDesc('start_date');
        }]);

        $users = $usersQuery->get();

        $allChallenges = $users->flatMap(fn (User $user) => $user->challenges);

        $stats = $this->buildStats($users, $allChallenges);

        $summary = [
            'categories' => $allChallenges->groupBy('category')->map->count()->sortDesc(),
            'difficulties' => $allChallenges->groupBy('difficulty')->map->count()->sortDesc(),
            'statuses' => $allChallenges->groupBy('status_key')->map->count(),
        ];

        $userOptions = User::query()
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role']);

        return [
            'filters' => $filters,
            'categories' => $categories,
            'difficulties' => $difficulties,
            'statusOptions' => $statusOptions,
            'users' => $users,
            'userOptions' => $userOptions,
            'stats' => $stats,
            'summary' => $summary,
        ];
    }

    private function buildStats($users, $challenges): array
    {
        $statusCounts = $challenges->groupBy('status_key')->map->count();

        return [
            'users' => $users->count(),
            'challenges' => $challenges->count(),
            'active' => $statusCounts->get('ongoing', 0),
            'completed' => $statusCounts->get('completed', 0),
            'failed' => $statusCounts->get('failed', 0),
            'abandoned' => $statusCounts->get('abandoned', 0),
            'entries' => $challenges->sum('progress_entries_count'),
        ];
    }

    private function statusOptions(): array
    {
        return [
            'ongoing' => 'En progreso',
            'completed' => 'Completado',
            'failed' => 'Fallido',
            'abandoned' => 'Abandonado',
        ];
    }

    private function applyChallengeFilters(Builder|Relation $query, array $filters): void
    {
        if (! empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (! empty($filters['difficulty'])) {
            $query->where('difficulty', $filters['difficulty']);
        }

        if (! empty($filters['status'])) {
            $today = today()->toDateString();

            $query->where(function (Builder $statusQuery) use ($filters, $today) {
                switch ($filters['status']) {
                    case 'completed':
                        $statusQuery->where('is_completed', true);
                        break;
                    case 'ongoing':
                        $statusQuery->where('is_completed', false)
                            ->where(function (Builder $dateQuery) use ($today) {
                                $dateQuery->whereNull('end_date')
                                    ->orWhere('end_date', '>=', $today);
                            });
                        break;
                    case 'abandoned':
                        $statusQuery->where('is_completed', false)
                            ->where('end_date', '<', $today)
                            ->whereDoesntHave('progressEntries');
                        break;
                    case 'failed':
                        $statusQuery->where('is_completed', false)
                            ->where('end_date', '<', $today)
                            ->whereHas('progressEntries');
                        break;
                }
            });
        }
    }
}
