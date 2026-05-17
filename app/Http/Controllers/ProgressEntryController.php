<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProgressEntryRequest;
use App\Http\Requests\UpdateProgressEntryRequest;
use App\Models\Challenge;
use App\Models\ProgressEntry;
use Illuminate\Database\QueryException;

class ProgressEntryController extends Controller
{
    public function index(Challenge $challenge)
    {
        $this->authorize('view', $challenge);

        $entries = $challenge->progressEntries()
            ->orderBy('progress_date', 'desc')
            ->paginate(20);

        return view('progress.index', compact('challenge', 'entries'));
    }

    public function create(Challenge $challenge)
    {
        $this->authorize('logProgress', $challenge);

        if ($challenge->todayLogged()) {
            return redirect()->route('challenges.show', $challenge)
                ->with('info', 'Ya registraste tu progreso de hoy para este reto.');
        }

        return view('progress.create', compact('challenge'));
    }

    public function store(StoreProgressEntryRequest $request, Challenge $challenge)
    {
        $this->authorize('logProgress', $challenge);

        // Verificar duplicado
        $exists = ProgressEntry::where('challenge_id', $challenge->id)
            ->where('progress_date', today()->toDateString())
            ->exists();

        if ($exists) {
            return redirect()->route('challenges.show', $challenge)
                ->with('info', 'Ya existe un registro para hoy.');
        }

        try {
            ProgressEntry::create([
                'challenge_id'  => $challenge->id,
                'user_id'       => $request->user()->id,
                'progress_date' => today()->toDateString(),
                'notes'         => $request->validated()['notes'] ?? null,
                'completed'     => $request->validated()['completed'],
            ]);
        } catch (QueryException $e) {
            if ($this->isDuplicateProgressDateConstraint($e)) {
                return redirect()->route('challenges.show', $challenge)
                    ->with('info', 'Ya existe un registro para hoy.');
            }

            throw $e;
        }

        $challenge->refreshCurrentStreak();
        $challenge->refreshCompletionStatus();

        return redirect()->route('challenges.show', $challenge)
            ->with('success', '¡Progreso registrado!');
    }

    public function edit(Challenge $challenge, ProgressEntry $entry)
    {
        $this->authorize('logProgress', $challenge);
        $this->ensureEntryBelongsToChallenge($challenge, $entry);

        return view('progress.edit', compact('challenge', 'entry'));
    }

    public function update(UpdateProgressEntryRequest $request, Challenge $challenge, ProgressEntry $entry)
    {
        $this->authorize('logProgress', $challenge);
        $this->ensureEntryBelongsToChallenge($challenge, $entry);

        $entry->update($request->validated());

        $challenge->refreshCurrentStreak();
        $challenge->refreshCompletionStatus();

        return redirect()->route('progress.index', $challenge)
            ->with('success', 'Registro actualizado correctamente.');
    }

    public function destroy(Challenge $challenge, ProgressEntry $entry)
    {
        $this->authorize('logProgress', $challenge);
        $this->ensureEntryBelongsToChallenge($challenge, $entry);

        $entry->delete();

        $challenge->refreshCurrentStreak();
        $challenge->refreshCompletionStatus();

        return redirect()->route('progress.index', $challenge)
            ->with('success', 'Registro eliminado correctamente.');
    }

    private function ensureEntryBelongsToChallenge(Challenge $challenge, ProgressEntry $entry): void
    {
        if ($entry->challenge_id !== $challenge->id || $entry->user_id !== $challenge->user_id) {
            abort(404);
        }
    }

    private function isDuplicateProgressDateConstraint(QueryException $e): bool
    {
        $sql = $e->getMessage();

        return str_contains($sql, 'progress_entries_challenge_id_progress_date_unique')
            || str_contains($sql, 'UNIQUE constraint failed: progress_entries.challenge_id, progress_entries.progress_date')
            || str_contains($sql, 'Duplicate entry');
    }
}