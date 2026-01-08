<?php

use Illuminate\Support\Facades\Route;
use Modules\Landing\App\Http\Controllers\LandingController;

Route::name('landing.')->group(function () {
    Route::get('/', [LandingController::class, 'home'])->name('home');
    Route::get('/about', [LandingController::class, 'page'])->defaults('slug', 'about')->name('about');
    Route::get('/faq', [LandingController::class, 'page'])->defaults('slug', 'faq')->name('faq');
    Route::get('/privacy', [LandingController::class, 'page'])->defaults('slug', 'privacy')->name('privacy');
    Route::get('/terms', [LandingController::class, 'page'])->defaults('slug', 'terms')->name('terms');
    Route::get('/refund', [LandingController::class, 'page'])->defaults('slug', 'refund')->name('refund');
    Route::get('/app-faq', [\Modules\Setting\App\Http\Controllers\SettingController::class, 'faq'])->name('app_faq');
    Route::get('/app-about', [\Modules\Setting\App\Http\Controllers\SettingController::class, 'about'])->name('app_about');
    Route::get('/app-refund', [\Modules\Setting\App\Http\Controllers\SettingController::class, 'refund'])->name('app_refund');
    Route::get('/app-terms', [\Modules\Setting\App\Http\Controllers\SettingController::class, 'terms'])->name('app_terms');
    Route::get('/app-privacy', [\Modules\Setting\App\Http\Controllers\SettingController::class, 'privacy'])->name('app_privacy');
    Route::get('/{slug}', [LandingController::class, 'page'])->name('page');
});

Route::fallback(function () {
    abort(404);
});

// Landing Settings (Dashboard)
Route::middleware(['web', 'auth:dashboard'])->prefix('tasawk')->name('dashboard.')->group(function () {
    Route::get('/landing-settings', [\Modules\Landing\App\Http\Controllers\LandingSettingController::class, 'edit'])->name('landing-settings.edit');
    Route::put('/landing-settings', [\Modules\Landing\App\Http\Controllers\LandingSettingController::class, 'update'])->name('landing-settings.update');

    Route::resource('client-reviews', \Modules\Landing\App\Http\Controllers\ClientReviewController::class)->except(['show']);
});
