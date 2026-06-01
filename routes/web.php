<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\ChallengeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgressEntryController;
use Illuminate\Support\Facades\Route;

// Landing page (guests). Authenticated users go straight to the dashboard.
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('landing');
})->name('home');

// Rutas protegidas por autenticación
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Perfil (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUD de Retos
    Route::resource('challenges', ChallengeController::class);

    Route::patch('/challenges/{challenge}/complete', [ChallengeController::class, 'complete'])
        ->name('challenges.complete');

    // Progreso diario
    Route::get('/challenges/{challenge}/progress', [ProgressEntryController::class, 'index'])
         ->name('progress.index');
    Route::get('/challenges/{challenge}/progress/create', [ProgressEntryController::class, 'create'])
         ->name('progress.create');
    Route::post('/challenges/{challenge}/progress', [ProgressEntryController::class, 'store'])
         ->name('progress.store');
        Route::get('/challenges/{challenge}/progress/{entry}/edit', [ProgressEntryController::class, 'edit'])
            ->name('progress.edit');
        Route::put('/challenges/{challenge}/progress/{entry}', [ProgressEntryController::class, 'update'])
            ->name('progress.update');
        Route::delete('/challenges/{challenge}/progress/{entry}', [ProgressEntryController::class, 'destroy'])
            ->name('progress.destroy');

    // Panel Admin (solo role:admin)
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/pdf', [AdminReportController::class, 'pdf'])->name('reports.pdf');
        Route::patch('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    });
});

require __DIR__.'/auth.php';