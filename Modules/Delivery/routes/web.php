<?php

use Illuminate\Support\Facades\Route;
use Modules\Delivery\App\Http\Controllers\DeliveryController;

Route::prefix('tasawk')->middleware(['auth:dashboard', \Modules\Dashboard\App\Http\Middleware\CheckRoutePermission::class])->name('delivery.')->group(function () {
    // Deliveries
    Route::resource('deliveries', DeliveryController::class);

    Route::delete('/deliveries', [DeliveryController::class, 'bulkDestroy'])->name('deliveries.bulkDestroy');
});



