<?php

use Illuminate\Support\Facades\Route;
use Modules\Admin\App\Http\Controllers\Admin\AdminController;
use Modules\Admin\App\Http\Controllers\Admin\AuthController;
use Modules\Admin\App\Http\Controllers\Admin\DashboardController;

// Admin Authentication (keep original route names)
Route::prefix('tasawk')->group(function () {
    Route::resource('login', AuthController::class)
        ->only('index', 'store', 'destroy')
        ->names([
            'index' => 'login',
        ]);

    Route::get('forgot-password', [AuthController::class, 'forgotPassword'])->name('login.forgot');
    Route::post('forgot-password', [AuthController::class, 'sendResetOtp'])->name('login.forgot.send');
    Route::get('verify-otp', [AuthController::class, 'verifyOtpForm'])->name('login.verify');
    Route::post('verify-otp', [AuthController::class, 'verifyOtp'])->name('login.verify.perform');
    Route::get('reset-password', [AuthController::class, 'resetPasswordForm'])->name('login.reset');
    Route::post('reset-password', [AuthController::class, 'resetPassword'])->name('login.reset.perform');
});

// Admin Dashboard and resources (protected)
Route::prefix('tasawk')
    ->middleware(['auth:dashboard', \Modules\Dashboard\App\Http\Middleware\CheckRoutePermission::class])
    ->name('dashboard.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('index');

        Route::get('/{model}/toggle-boolean/{id}/{field}/{module?}', [DashboardController::class, 'toggleBoolean'])->name('model.toggle');

        Route::resource('admins', AdminController::class);
        Route::delete('/admins', [AdminController::class, 'bulkDestroy'])->name('admins.bulkDestroy');

        Route::get('/forms', [DashboardController::class, 'forms'])->name('forms');
        Route::get('/tables', [DashboardController::class, 'tables'])->name('tables');
        Route::get('/modals', [DashboardController::class, 'modals'])->name('modals');
        Route::get('/toasters', [DashboardController::class, 'toasters'])->name('toasters');
        Route::get('/payments', [DashboardController::class, 'payments'])->name('payments');
        Route::get('/contact', [DashboardController::class, 'contact'])->name('contact');
        Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
        Route::put('/settings', [DashboardController::class, 'settingsUpdate'])->name('settingsUpdate');
    });
