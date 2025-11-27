<?php

use Illuminate\Support\Facades\Route;
use Modules\Cart\App\Http\Controllers\CartController;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::apiResource('carts', CartController::class)
        ->except('show');
    
    Route::post('carts/apply-coupon', [CartController::class, 'applyCoupon']);
    Route::post('carts/remove-coupon', [CartController::class, 'removeCoupon']);
});


