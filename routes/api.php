<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChallengeApiController;
use App\Http\Controllers\Api\ProgressEntryApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Auth publico (tokens)
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Información del usuario autenticado
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return response()->json([
        'success' => true,
        'message' => 'User loaded successfully.',
        'data' => $request->user(),
    ]);
});

// API de Retos — protegida con Sanctum
// Route names are prefixed with "api." so they never collide with web Route::resource names.
Route::middleware('auth:sanctum')
    ->name('api.')
    ->scopeBindings()
    ->group(function () {
        Route::apiResource('challenges', ChallengeApiController::class);

        Route::get('/challenges/{challenge}/entries', [ProgressEntryApiController::class, 'index'])
            ->name('challenges.entries.index');
        Route::post('/challenges/{challenge}/entries', [ProgressEntryApiController::class, 'store'])
            ->name('challenges.entries.store');
        Route::get('/challenges/{challenge}/entries/{entry}', [ProgressEntryApiController::class, 'show'])
            ->name('challenges.entries.show');
        Route::match(['put', 'patch'], '/challenges/{challenge}/entries/{entry}', [ProgressEntryApiController::class, 'update'])
            ->name('challenges.entries.update');
        Route::delete('/challenges/{challenge}/entries/{entry}', [ProgressEntryApiController::class, 'destroy'])
            ->name('challenges.entries.destroy');
    });
