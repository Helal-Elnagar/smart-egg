<?php

use Illuminate\Support\Facades\Route;
use Modules\Stores\App\Http\Controllers\Api\StoreAuthController;
use Modules\Stores\App\Http\Controllers\Api\StoreResetPasswordController;

Route::prefix('store')->group(function () {
    Route::post('/register', [StoreAuthController::class, 'register'])->name('api.store.register');
    Route::post('/verify-otp', [StoreAuthController::class, 'verifyOtp'])->name('api.store.verify_otp');
    Route::post('/resend-otp', [StoreAuthController::class, 'resendOtp'])->name('api.store.resend_otp');
    Route::post('/send-reset-password', [StoreResetPasswordController::class, 'sendResetPassword'])->name('api.store.send_reset_password');
        Route::post('verify-reset-password-otp', [StoreResetPasswordController::class, 'verifyOtp']);

    Route::post('/reset-password', [StoreResetPasswordController::class, 'resetPassword'])->name('api.store.reset_password');
    Route::post('/login', [StoreAuthController::class, 'login'])->name('api.store.login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [StoreAuthController::class, 'logout'])->name('api.store.logout');
        Route::post('/delete-account', [StoreAuthController::class, 'deleteAccount'])->name('api.store.delete_account');
        Route::get('/profile', [StoreAuthController::class, 'profile'])->name('api.store.profile');
        Route::put('/profile', [StoreAuthController::class, 'updateProfile'])->name('api.store.profile.update');
        Route::post('/update-notify', [StoreAuthController::class, 'updateNotify'])->name('api.store.notify.update');
        Route::put('/update-password', [StoreAuthController::class, 'updatePassword'])->name('api.store.password.update');

    });
});
