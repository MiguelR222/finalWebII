<?php

namespace App\Providers;

use App\Models\Challenge;
use App\Models\ProgressEntry;
use App\Models\User;
use App\Policies\ChallengePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Challenge::class, ChallengePolicy::class);
        Gate::define('viewAdminReports', fn (User $user) => $user->isAdmin());

        Route::bind('entry', function (string $value, \Illuminate\Routing\Route $route) {
            $challenge = $route->parameter('challenge');

            if (! $challenge instanceof Challenge) {
                $challenge = Challenge::findOrFail($challenge);
            }

            return ProgressEntry::query()
                ->where('challenge_id', $challenge->id)
                ->whereKey($value)
                ->firstOrFail();
        });
    }
}
