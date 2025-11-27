<?php

use Illuminate\Support\Facades\Route;
use Modules\Order\App\Http\Controllers\api\Client\OrderController;
use Modules\Order\App\Http\Controllers\api\Delivery\OrderController as DeliveryOrderController;

Route::prefix('v1')->middleware(['auth:sanctum'])->group(function () {

    Route::prefix('orders')->group(function () {
        Route::get('/', [OrderController::class, 'getOrders'])->name('orders.list');
        Route::get('{id}', [OrderController::class, 'getOrder'])->name('orders.show');
        Route::post('create', [OrderController::class, 'createOrder'])->name('orders.create');

    });


    Route::prefix('delivery')
    ->middleware(['auth:sanctum'])
    ->group(function () {
        Route::get('orders', [DeliveryOrderController::class, 'index'])
            ->name('delivery.orders.index');

        // Order details
        Route::get('orders/{id}', [DeliveryOrderController::class, 'show'])
            ->name('delivery.orders.show');

        // Update order status
        Route::put('orders/{id}/status', [DeliveryOrderController::class, 'updateStatus'])
            ->name('delivery.orders.updateStatus');

        Route::patch('switch-order'                          ,[DeliveryOrderController::class,       'switchAcceptOrders']);




    });















});



