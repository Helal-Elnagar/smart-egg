<?php

use Illuminate\Support\Facades\Route;
use Modules\Order\App\Http\Controllers\api\Client\OrderController;
use Modules\Order\App\Http\Controllers\api\Delivery\OrderController as DeliveryOrderController;

Route::middleware(['auth:sanctum'])->group(function () {

    Route::prefix('orders')->group(function () {
        Route::get('/', [OrderController::class, 'getOrders'])->name('orders.list');
        Route::post('create', [OrderController::class, 'createOrder'])->name('orders.create');
        Route::post('cancel-request', [OrderController::class, 'requestCancel'])->name('orders.request_cancel');
        Route::post('report-problem', [OrderController::class, 'reportProblem'])->name('orders.report_problem');
        Route::post('rate', [OrderController::class, 'rate'])->name('orders.rate');
        Route::get('{id}', [OrderController::class, 'getOrder'])->where('id', '[0-9]+')->name('orders.show');
        Route::get('{id}/invoice', [OrderController::class, 'downloadInvoice'])->where('id', '[0-9]+')->name('orders.invoice');
    });
});



