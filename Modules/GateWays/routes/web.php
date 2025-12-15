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

Route::get('gateways/paymob/callback', [PaymobController::class, 'callback'])->name('gateways.paymob.callback');
Route::any('gateways/paymob/webhook', [PaymobController::class, 'webhook'])
    ->withoutMiddleware([VerifyCsrfToken::class])
    ->name('gateways.paymob.webhook');

Route::get('gateways/myfatoorah/callback', [MyFatoorahController::class, 'callback'])->name('gateways.myfatoorah.callback');
Route::get('gateways/myfatoorah/success', [MyFatoorahController::class, 'success'])->name('gateways.myfatoorah.success');
Route::get('gateways/myfatoorah/error', [MyFatoorahController::class, 'error'])->name('gateways.myfatoorah.error');
Route::any('gateways/myfatoorah/webhook', [MyFatoorahController::class, 'webhook'])
    ->withoutMiddleware([VerifyCsrfToken::class])
    ->name('gateways.myfatoorah.webhook');
