<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreChallengeRequest;
use App\Http\Requests\UpdateChallengeRequest;
use App\Models\Challenge;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ChallengeController extends Controller
{
    public function index(Request $request)
    {
        $query = Challenge::query()
            ->visibleTo($request->user())
            ->withCount([
                'progressEntries as completed_entries_count' => fn($q) => $q->where('completed', true),
            ])
            ->latest();

        if ($request->user()->isAdmin()) {
            $query->with('user');
        }

        $challenges = $query->paginate(10);

        return view('challenges.index', compact('challenges'));
    }

    public function create()
    {
        $categories  = Challenge::categories();
        $difficulties = Challenge::difficulties();
        return view('challenges.create', compact('categories', 'difficulties'));
    }

    public function store(StoreChallengeRequest $request)
    {
        $data = $request->validated();
        $data['user_id']    = $request->user()->id;
        $data['end_date']   = Carbon::parse($data['start_date'])
            ->addDays($data['target_days'] - 1)
            ->toDateString();

        Challenge::create($data);

        return redirect()->route('challenges.index')
            ->with('success', '¡Reto creado exitosamente!');
    }

    public function show(Challenge $challenge)
    {
        $this->authorize('view', $challenge);

        if (request()->user()?->isAdmin()) {
            $challenge->load('user');
        }

        $entries = $challenge->progressEntries()
            ->orderBy('progress_date', 'desc')
            ->paginate(15);

        $todayLogged = $challenge->todayLogged();

        return view('challenges.show', compact('challenge', 'entries', 'todayLogged'));
    }

    public function edit(Challenge $challenge)
    {
        $this->authorize('update', $challenge);

        $categories   = Challenge::categories();
        $difficulties = Challenge::difficulties();

        return view('challenges.edit', compact('challenge', 'categories', 'difficulties'));
    }

    public function update(UpdateChallengeRequest $request, Challenge $challenge)
    {
        $this->authorize('update', $challenge);

        $data = $request->validated();
        $data['end_date'] = Carbon::parse($data['start_date'])
            ->addDays($data['target_days'] - 1)
            ->toDateString();

        $challenge->update($data);

        return redirect()->route('challenges.show', $challenge)
            ->with('success', 'Reto actualizado correctamente.');
    }

    public function destroy(Challenge $challenge)
    {
        $this->authorize('delete', $challenge);

        $challenge->delete();

        return redirect()->route('challenges.index')
            ->with('success', 'Reto eliminado.');
    }

    public function complete(Challenge $challenge)
    {
        $this->authorize('update', $challenge);

        $challenge->update(['is_completed' => true]);

        return redirect()->route('challenges.show', $challenge)
            ->with('success', 'Reto marcado como completado.');
    }
}