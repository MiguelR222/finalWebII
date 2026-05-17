<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreProgressEntryRequest;
use App\Http\Requests\UpdateProgressEntryRequest;
use App\Models\Challenge;
use App\Models\ProgressEntry;
use Illuminate\Http\Request;

class ProgressEntryApiController extends ApiController
{
    public function index(Request $request, Challenge $challenge)
    {
        $this->authorize('view', $challenge);

        $entries = $challenge->progressEntries()
            ->orderBy('progress_date', 'desc')
            ->get();

        return $this->success('Progress entries loaded successfully.', [
            'challenge' => $challenge->title,
            'items'     => $entries,
            'total'     => $entries->count(),
        ]);
    }

    public function store(StoreProgressEntryRequest $request, Challenge $challenge)
    {
        $this->authorize('logProgress', $challenge);

        $exists = ProgressEntry::where('challenge_id', $challenge->id)
            ->where('progress_date', today()->toDateString())
            ->exists();

        if ($exists) {
            return $this->error('Ya existe un registro de progreso para hoy en este reto.', 422);
        }

        $entry = ProgressEntry::create([
            'challenge_id'  => $challenge->id,
            'user_id'       => $request->user()->id,
            'progress_date' => today()->toDateString(),
            'notes'         => $request->validated()['notes'] ?? null,
            'completed'     => $request->validated()['completed'],
        ]);

        $challenge->refreshCurrentStreak();
        $challenge->refreshCompletionStatus();

        return $this->success('Progreso registrado.', $entry, 201);
    }

    public function show(Challenge $challenge, ProgressEntry $entry)
    {
        $this->authorize('view', $challenge);

        if ($entry->challenge_id !== $challenge->id) {
            return $this->error('Registro no encontrado para este reto.', 404);
        }

        return $this->success('Progress entry loaded successfully.', $entry);
    }

    public function update(UpdateProgressEntryRequest $request, Challenge $challenge, ProgressEntry $entry)
    {
        $this->authorize('logProgress', $challenge);

        if ($entry->challenge_id !== $challenge->id) {
            return $this->error('Registro no encontrado para este reto.', 404);
        }

        $entry->update($request->validated());

        $challenge->refreshCurrentStreak();
        $challenge->refreshCompletionStatus();

        return $this->success('Registro actualizado.', $entry->fresh());
    }

    public function destroy(Challenge $challenge, ProgressEntry $entry)
    {
        $this->authorize('delete', $challenge);

        if ($entry->challenge_id !== $challenge->id) {
            return $this->error('Registro no encontrado para este reto.', 404);
        }

        $entry->delete();

        $challenge->refreshCurrentStreak();
        $challenge->refreshCompletionStatus();

        return $this->success('Registro eliminado.', (object) []);
    }
}