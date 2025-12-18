<?php

use Illuminate\Support\Facades\Route;
use Modules\Cart\App\Http\Controllers\CartController;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::apiResource('carts', CartController::class)
        ->except('show');
    
    Route::post('carts/apply-coupon', [CartController::class, 'applyCoupon']);
    Route::post('carts/remove-coupon', [CartController::class, 'removeCoupon']);

        Route::post('carts/apply-wallet', [CartController::class, 'applyWalletDeduction']);
    Route::post('carts/remove-wallet', [CartController::class, 'removeWalletDeduction']);
});


