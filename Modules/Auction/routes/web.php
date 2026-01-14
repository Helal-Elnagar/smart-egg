<?php

use Illuminate\Support\Facades\Route;
use Modules\Auction\Http\Controllers\Admin\AuctionController;
use Modules\Auction\Models\Auction;
use Modules\Dashboard\App\Http\Middleware\CheckRoutePermission;

Route::prefix('tasawk')
    ->middleware(['auth:dashboard', CheckRoutePermission::class])
    ->name('dashboard.')
    ->group(function () {
        Route::resource('auctions', AuctionController::class)->only(['index', 'show']);
    });

// Signed public route to view auction invoice
Route::middleware(['web', 'signed'])->get('/auction/invoice/{id}', function ($id) {
    $auction = Auction::with(['organization', 'address', 'paymentMethod', 'offers.items.product', 'offers.items.variant', 'items'])->findOrFail((int) $id);

    return view('auction::invoice', compact('auction'));
})->name('auction.invoice');
