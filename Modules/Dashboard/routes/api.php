<?php

use Illuminate\Support\Facades\Route;

// Dashboard API controller moved to Admin module

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    // Route moved to Admin module
});
