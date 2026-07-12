<?php

use Whilesmart\Leads\Models\Lead;

return [
    'register_routes' => env('LEADS_REGISTER_ROUTES', true),
    'route_prefix' => env('LEADS_ROUTE_PREFIX', 'api'),
    'route_middleware' => ['api', 'auth:sanctum'],

    'leads_table' => env('LEADS_TABLE', 'leads'),

    // Swap the model for a host subclass without touching the package.
    'models' => [
        'lead' => Lead::class,
    ],
];
