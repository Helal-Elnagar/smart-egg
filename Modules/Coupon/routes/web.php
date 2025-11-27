<?php

use Illuminate\Support\Facades\Route;
use Modules\Coupon\App\Http\Controllers\CouponController;
use Modules\Dashboard\App\Http\Middleware\CheckRoutePermission;

Route::prefix('tasawk')->middleware(['auth:dashboard', CheckRoutePermission::class])->name('coupon.')->group(function () {
    // Coupons
    Route::resource('coupons', CouponController::class);
    Route::delete('/coupons', [CouponController::class, 'bulkDestroy'])->name('coupons.bulkDestroy');
});



