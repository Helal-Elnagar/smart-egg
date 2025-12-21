<?php

use Illuminate\Support\Facades\Route;
use Modules\Auction\App\Http\Controllers\Admin\AuctionController;

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('auctions', AuctionController::class);
});
