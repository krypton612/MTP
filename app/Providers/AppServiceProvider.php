<?php

namespace App\Providers;

use App\Models\Preinscripcion;
use App\Observers\PreinscripcionObserver;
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
        Preinscripcion::observe(PreinscripcionObserver::class);
    }
}
