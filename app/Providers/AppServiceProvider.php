<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        // Autocomplete and trip search proxy every request to the MOTIS
        // server, so they are rate limited to keep the instance within the
        // Transitous fair-use policy and to prevent abuse.
        RateLimiter::for('places', fn (Request $request): Limit => Limit::perMinute(60));

        RateLimiter::for('trips', fn (Request $request): Limit => Limit::perMinute(30));
    }
}
