<?php

use Illuminate\Support\Facades\Route;
use Whilesmart\Leads\Http\Controllers\LeadController;

Route::apiResource('leads', LeadController::class);
Route::patch('leads/{lead}/status', [LeadController::class, 'updateStatus']);
