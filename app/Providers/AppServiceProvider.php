<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('gift-assistant', fn (Request $request) => [
            Limit::perMinute(6)->by('minute:'.$request->user()->id),
            Limit::perDay(60)->by('day:'.$request->user()->id),
        ]);

        Paginator::useBootstrapFive();
        Model::preventLazyLoading(! $this->app->isProduction());
    }
}
