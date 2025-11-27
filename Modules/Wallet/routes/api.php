<?php

use Illuminate\Support\Facades\Route;
use Modules\Wallet\Http\Controllers\Api\WalletController;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::prefix('wallet')->group(function () {
        Route::get('balance', [WalletController::class, 'balance']);
        Route::get('transactions', [WalletController::class, 'transactions']);
        Route::get('transactions/{id}', [WalletController::class, 'show']);
        Route::post('deposit', [WalletController::class, 'deposit']);
        Route::post('withdraw', [WalletController::class, 'withdraw']);
        Route::post('transfer', [WalletController::class, 'transfer']);
    });
});
