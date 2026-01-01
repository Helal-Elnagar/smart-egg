<?php

use Illuminate\Support\Facades\Route;
use Modules\Organiztion\App\Http\Controllers\Api\OrganizationAuthController;
use Modules\Organiztion\App\Http\Controllers\Api\OrganizationResetPasswordController;

Route::prefix('organization')->group(function () {
    Route::post('/register', [OrganizationAuthController::class, 'register'])->name('api.organization.register');
    Route::post('/verify-otp', [OrganizationAuthController::class, 'verifyOtp'])->name('api.organization.verify_otp');
    Route::post('/resend-otp', [OrganizationAuthController::class, 'resendOtp'])->name('api.organization.resend_otp');
    Route::post('/send-reset-password', [OrganizationResetPasswordController::class, 'sendResetPassword'])->name('api.organization.send_reset_password');
         Route::post('verify-reset-password-otp', [OrganizationResetPasswordController::class, 'verifyOtp']);

    Route::post('/reset-password', [OrganizationResetPasswordController::class, 'resetPassword'])->name('api.organization.reset_password');
    Route::post('/login', [OrganizationAuthController::class, 'login'])->name('api.organization.login');
    Route::get('/top-rated-suppliers', [OrganizationAuthController::class, 'topRatedSuppliers'])->name('api.organization.top_rated_suppliers');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [OrganizationAuthController::class, 'logout'])->name('api.organization.logout');
        Route::post('/delete-account', [OrganizationAuthController::class, 'deleteAccount'])->name('api.organization.delete_account');
        Route::get('/profile', [OrganizationAuthController::class, 'profile'])->name('api.organization.profile');
        Route::post('/update-profile', [OrganizationAuthController::class, 'updateProfile']);
        Route::post('/update-notify', [OrganizationAuthController::class, 'updateNotify'])->name('api.organization.notify.update');
        Route::put('/update-password', [OrganizationAuthController::class, 'updatePassword'])->name('api.organization.password.update');

    });
});
