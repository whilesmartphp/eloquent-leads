<?php

namespace Whilesmart\Leads;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class LeadsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/leads.php', 'leads');
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        $this->publishes([
            __DIR__.'/../config/leads.php' => config_path('leads.php'),
        ], 'leads-config');

        $this->publishes([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], 'leads-migrations');

        if (config('leads.register_routes', true)) {
            Route::middleware(config('leads.route_middleware', ['api', 'auth:sanctum']))
                ->prefix(config('leads.route_prefix', 'api'))
                ->group(__DIR__.'/../routes/api.php');
        }
    }
}
