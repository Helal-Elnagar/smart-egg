<?php

use Illuminate\Support\Facades\Route;
use Modules\Supplier\App\Http\Controllers\Auth\AuthController;

Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'login')->name('auth.login');
    Route::post('/login', 'submitLogin')->name('auth.login.submit');
    Route::post('/logout', 'logout')->middleware('auth:supplier')->name('auth.logout');
    Route::get('/forget-password', 'forgetPassword')->name('auth.forget');
    Route::post('/forget-password', 'submitForgetPassword')->name('auth.forget.submit');
    Route::get('/new-password', 'newPassword')->name('auth.new_password');
    Route::post('/new-password', 'submitNewPassword')->name('auth.new_password.submit');
    Route::get('/register', 'registerStepOne')->name('auth.register.step1');
    Route::post('/register', 'submitRegisterStepOne')->name('auth.register.step1.submit');
    Route::get('/register/step-2', 'registerStepTwo')->name('auth.register.step2');
    Route::post('/register/step-2', 'submitRegisterStepTwo')->name('auth.register.step2.submit');
    Route::get('/verification-code', 'verificationCode')->name('auth.verification');
    Route::post('/verification-code', 'submitVerificationCode')->name('auth.verification.submit');
    Route::get('/register/success', 'registerSuccess')->name('auth.register.success');
});

// Supplier website pages (protected)
Route::middleware(['auth:supplier'])->group(function () {
    Route::view('/home', 'supplier::website.pages.home')->name('website.home');
    Route::view('/orders', 'supplier::website.pages.orders')->name('website.orders');
    Route::view('/files', 'supplier::website.pages.files')->name('website.files');
    Route::view('/notifications', 'supplier::website.pages.notifications')->name('website.notifications');
    Route::view('/wallet', 'supplier::website.pages.wallet')->name('website.wallet');
});
