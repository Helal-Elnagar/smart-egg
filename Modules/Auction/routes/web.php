<?php

use Illuminate\Support\Facades\Route;
use Modules\Auction\Http\Controllers\Admin\AuctionController;
use Modules\Dashboard\App\Http\Middleware\CheckRoutePermission;

Route::prefix('tasawk')
    ->middleware(['auth:dashboard', CheckRoutePermission::class])
    ->name('dashboard.')
    ->group(function () {
        Route::resource('auctions', AuctionController::class)->only(['index', 'show']);
    });
