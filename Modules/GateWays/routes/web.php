<?php

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;
use Modules\GateWays\Http\Controllers\GateWaysController;
use Modules\GateWays\Http\Controllers\MyFatoorahController;
use Modules\GateWays\Http\Controllers\PaymobController;

Route::middleware(['auth:dashboard'])->group(function () {
    Route::resource('tasawk/gateways', GateWaysController::class)->names('gateways');

    Route::post('gateways/paymob/pay', [PaymobController::class, 'pay'])->name('gateways.paymob.pay');
    Route::get('gateways/paymob/diagnostics', [PaymobController::class, 'diagnostics'])->name('gateways.paymob.diagnostics');

    Route::post('gateways/myfatoorah/pay', [MyFatoorahController::class, 'pay'])->name('gateways.myfatoorah.pay');
    Route::get('gateways/myfatoorah/diagnostics', [MyFatoorahController::class, 'diagnostics'])->name('gateways.myfatoorah.diagnostics');
});

Route::get('/paymob/callback', [PaymobController::class, 'callback'])->name('paymob.callback');
Route::any('/paymob/webhook', [PaymobController::class, 'webhook'])
    ->withoutMiddleware([VerifyCsrfToken::class])
    ->name('paymob.webhook');

// Removed legacy MyFatoorah public routes in favor of callback-style endpoints

// New callback-style endpoints
Route::get('payment/callback', [MyFatoorahController::class, 'callback'])->name('payment.callback');
Route::get('success/callback', [MyFatoorahController::class, 'success'])->name('success.callback');
Route::get('error/callback', [MyFatoorahController::class, 'error'])->name('error.callback');
