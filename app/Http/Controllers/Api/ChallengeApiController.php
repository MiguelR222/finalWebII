<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreChallengeRequest;
use App\Http\Requests\UpdateChallengeRequest;
use App\Models\Challenge;
use Illuminate\Http\Request;

class ChallengeApiController extends ApiController
{
    public function index(Request $request)
    {
        $challenges = Challenge::query()
            ->visibleTo($request->user())
            ->with('user')
            ->withCount([
                'progressEntries as completed_entries_count' => fn($q) => $q->where('completed', true),
            ])
            ->latest()
            ->get()
            ->map(fn($c) => [
                'id'                  => $c->id,
                'title'               => $c->title,
                'description'         => $c->description,
                'category'            => $c->category,
                'difficulty'          => $c->difficulty,
                'target_days'         => $c->target_days,
                'current_streak'      => $c->current_streak,
                'is_completed'        => $c->is_completed,
                'progress_percentage' => $c->progress_percentage,
                'completed_days'      => $c->completed_days,
                'start_date'          => $c->start_date,
                'end_date'            => $c->end_date,
                'created_at'          => $c->created_at,
                'user'                => [
                    'id'   => $c->user?->id,
                    'name' => $c->user?->name,
                ],
            ]);

        return $this->success('Challenges loaded successfully.', [
            'items' => $challenges,
            'total' => $challenges->count(),
        ]);
    }

    public function store(StoreChallengeRequest $request)
    {
        $data = $request->validated();
        $data['user_id']  = $request->user()->id;
        $data['end_date'] = now()->parse($data['start_date'])
                                  ->addDays($data['target_days'] - 1)
                                  ->toDateString();

        $challenge = Challenge::create($data);

        return $this->success('Reto creado exitosamente.', $challenge, 201);
    }

    public function show(Request $request, Challenge $challenge)
    {
        $this->authorize('view', $challenge);

        $challenge->load('user');

        $payload = [
            'id'                  => $challenge->id,
            'title'               => $challenge->title,
            'description'         => $challenge->description,
            'category'            => $challenge->category,
            'difficulty'          => $challenge->difficulty,
            'target_days'         => $challenge->target_days,
            'current_streak'      => $challenge->current_streak,
            'is_completed'        => $challenge->is_completed,
            'progress_percentage' => $challenge->progress_percentage,
            'completed_days'      => $challenge->completed_days,
            'start_date'          => $challenge->start_date,
            'end_date'            => $challenge->end_date,
            'user'                => [
                'id'   => $challenge->user?->id,
                'name' => $challenge->user?->name,
            ],
            'recent_entries'      => $challenge->progressEntries()
                ->orderBy('progress_date', 'desc')
                ->take(5)
                ->get(),
        ];

        return $this->success('Challenge loaded successfully.', $payload);
    }

    public function update(UpdateChallengeRequest $request, Challenge $challenge)
    {
        $this->authorize('update', $challenge);

        $data = $request->validated();
        $data['end_date'] = now()->parse($data['start_date'])
                                  ->addDays($data['target_days'] - 1)
                                  ->toDateString();

        $challenge->update($data);

        return $this->success('Reto actualizado.', $challenge->fresh());
    }

    public function destroy(Challenge $challenge)
    {
        $this->authorize('delete', $challenge);

        $challenge->delete();

        return $this->success('Reto eliminado.', (object) []);
    }
}