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
        // Cualquiera puede registrarse, así que el portfolio público se limita a estos correos.
        \Illuminate\Support\Facades\Gate::define('manage-portfolio', function ($user) {
            $lista = array_filter(array_map('trim', explode(',', strtolower(config('services.portfolio_admins')))));
            return $lista ? in_array(strtolower($user->email), $lista) : app()->environment('local');
        });

        //
    }
}
