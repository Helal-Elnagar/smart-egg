<?php

use Illuminate\Support\Facades\Route;
use Modules\User\App\Http\Controllers\AddressController;
use Modules\User\App\Http\Controllers\AuthController;
use Modules\User\App\Http\Controllers\ProfileController;
use Modules\User\App\Http\Controllers\RegisterController;
use Modules\User\App\Http\Controllers\ResetPasswordController;

Route::prefix('user')->group(function () {
    // Auth
    Route::post('register', [RegisterController::class, 'store']);
    Route::post('verfiy-otp', [RegisterController::class, 'update']);
    Route::post('resend-otp', [RegisterController::class, 'resendOtp']);

    // Reset Password
    Route::post('send-reset-password', [ResetPasswordController::class, 'sendResetPassword']);
    Route::post('reset-password', [ResetPasswordController::class, 'resetPassword']);

    // Login
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

    // Profile
    Route::middleware('auth:sanctum')->controller(ProfileController::class)->group(function () {
        Route::get('profile', 'index');
        Route::put('update-profile', 'update');
    });

    // Addresses
    Route::resource('addresses', AddressController::class)->middleware('auth:sanctum');
});
