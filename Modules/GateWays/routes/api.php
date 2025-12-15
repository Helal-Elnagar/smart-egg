<?php

use Illuminate\Support\Facades\Route;
use Modules\GateWays\Http\Controllers\GateWaysController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('gateways', GateWaysController::class)->names('gateways');
});

// Webhook is defined in web routes; no API webhook here.
