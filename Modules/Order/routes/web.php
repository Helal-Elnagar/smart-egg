<?php

use Illuminate\Support\Facades\Route;
use Modules\Order\App\Http\Controllers\admin\OrderController;
use Modules\Dashboard\App\Http\Middleware\CheckRoutePermission;


Route::prefix('tasawk')
    ->middleware(['auth:dashboard', CheckRoutePermission::class])
    ->name('order.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Orders - Tabs / Pages
        |--------------------------------------------------------------------------
        */
        Route::get('orders', [OrderController::class, 'index'])
            ->name('orders.index');

        Route::get('orders/reported_problems', [OrderController::class, 'reportedProblems'])
            ->name('orders.reported_problems');

        Route::get('orders/cancel-requests', [OrderController::class, 'cancelRequests'])
            ->name('orders.cancel_requests');

        /*
        |--------------------------------------------------------------------------
        | Orders - Single Order
        |--------------------------------------------------------------------------
        */
        Route::get('orders/{order}', [OrderController::class, 'show'])
            ->whereNumber('order')
            ->name('orders.show');

        Route::get('orders/{order}/invoice', [OrderController::class, 'downloadInvoice'])
            ->whereNumber('order')
            ->name('orders.invoice');

        /*
        |--------------------------------------------------------------------------
        | Orders - Actions
        |--------------------------------------------------------------------------
        */
        Route::match(['put', 'patch', 'post'], 'orders/{order}', [OrderController::class, 'update'])
            ->whereNumber('order')
            ->name('orders.update');

        Route::post('orders/{order}/assign-delivery', [OrderController::class, 'assignDelivery'])
            ->whereNumber('order')
            ->name('orders.assign_delivery');

        Route::post('orders/{order}/resolve-request', [OrderController::class, 'resolveRequest'])
            ->whereNumber('order')
            ->name('orders.resolve_request');

        Route::delete('orders', [OrderController::class, 'bulkDestroy'])
            ->name('orders.bulk_destroy');

        /*
        |--------------------------------------------------------------------------
        | Delivery Users
        |--------------------------------------------------------------------------
        */
        Route::get('delivery-users', [OrderController::class, 'deliveryUsers'])
            ->name('delivery-users');
    });
