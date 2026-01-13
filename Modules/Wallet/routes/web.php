<?php

use Illuminate\Support\Facades\Route;
use Modules\Wallet\Http\Controllers\Admin\TransactionController;
use Modules\Wallet\Http\Controllers\Admin\WithDrawalsController;
use Modules\Wallet\Http\Controllers\Admin\ManualDepositController;

Route::prefix('tasawk')->middleware(['auth:dashboard', \Modules\Dashboard\App\Http\Middleware\CheckRoutePermission::class])->name('wallet.')->group(function () {
    Route::resource('transactions', TransactionController::class)->only(['index', 'show']);

    Route::resource('withdrawals', WithDrawalsController::class)->only(['index', 'update']);

    // Manual Deposit
    Route::get('manual-deposit/entities', [ManualDepositController::class, 'getEntities'])->name('manual-deposit.entities');
    Route::resource('manual-deposit', ManualDepositController::class)->except(['show']);
});
