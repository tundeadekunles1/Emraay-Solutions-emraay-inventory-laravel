<?php

namespace App\Providers;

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
        // Force HTTPS when behind a proxy (like Traefik) or in production without proxy
        if (request()->header('X-Forwarded-Proto') === 'https' || 
            request()->header('X-Forwarded-Ssl') === 'on' ||
            (config('app.env') === 'production' && 
             !request()->header('X-Forwarded-Proto') && 
             !request()->header('X-Forwarded-Ssl'))) {
            \URL::forceScheme('https');
        }
    }
}
