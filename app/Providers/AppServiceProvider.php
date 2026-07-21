<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('viewPulse', function (User $user) {
            return $user->hasRole('admin');
        });

        Gate::define('viewLogViewer', function (User $user) {
            return $user->hasRole('admin');
        });

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(config('rate-limiting.api_per_minute'))
                ->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('api:auth', function (Request $request) {
            return Limit::perMinute(config('rate-limiting.api_auth_per_minute'))
                ->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('strict', function (Request $request) {
            return Limit::perMinute(config('rate-limiting.strict_per_minute'))
                ->by($request->ip());
        });
    }
}
