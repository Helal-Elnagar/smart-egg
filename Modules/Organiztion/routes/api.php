<?php

use Illuminate\Support\Facades\Route;
use Modules\Organiztion\App\Http\Controllers\Api\OrganizationAuthController;

Route::prefix('organization')->group(function () {
    Route::post('/register', [OrganizationAuthController::class, 'register'])->name('api.organization.register');
    Route::post('/verify-otp', [OrganizationAuthController::class, 'verifyOtp'])->name('api.organization.verify_otp');
    Route::post('/resend-otp', [OrganizationAuthController::class, 'resendOtp'])->name('api.organization.resend_otp');
    Route::post('/login', [OrganizationAuthController::class, 'login'])->name('api.organization.login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [OrganizationAuthController::class, 'logout'])->name('api.organization.logout');
        Route::get('/profile', [OrganizationAuthController::class, 'profile'])->name('api.organization.profile');
        Route::put('/profile', [OrganizationAuthController::class, 'updateProfile'])->name('api.organization.profile.update');
    });
});
