<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\TestNotificationController;

Route::get('/', [\Modules\Landing\App\Http\Controllers\LandingController::class, 'home'])->name('landing.home');

// Public test page for fetching FCM device token
Route::get('/device-token', function () {
    return view('device-token');
})->name('device-token.test');

// Test notification page
Route::get('/test-notification', [TestNotificationController::class, 'index'])->name('test-notification');
Route::post('/test-notification/send', [TestNotificationController::class, 'send'])->name('test-notification.send');

// Locale switcher: stores in session and redirects back to the same page
Route::get('/locale/{locale}', function (Request $request, string $locale) {
    if (in_array($locale, ['ar', 'en'])) {
        $request->session()->put('locale', $locale);
    }

    return redirect()->back();
})->name('locale.switch');



Route::get('/run/{cmd}', function ($cmd) {
    Artisan::call($cmd);
    return Artisan::output();
});

