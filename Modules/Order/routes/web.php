<?php

use Illuminate\Support\Facades\Route;
use Modules\Order\App\Http\Controllers\admin\OrderController;

Route::prefix('tasawk')
->middleware(['auth:dashboard', \Modules\Dashboard\App\Http\Middleware\CheckRoutePermission::class])
->name('order.')->group(function () {
    // Orders - Custom routes must come before resource routes
     Route::get('delivery-users', [OrderController::class, 'deliveryUsers'])->name('delivery-users');
    Route::post('{order}/assign-delivery', [OrderController::class, 'assignDelivery'])->name('assign-delivery');
    Route::delete('/orders', [OrderController::class, 'bulkDestroy'])->name('orders.bulkDestroy');

    Route::resource('orders', OrderController::class)
        ->except('edit', 'create', 'store');


});





