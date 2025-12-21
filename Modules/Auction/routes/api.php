<?php

use Illuminate\Support\Facades\Route;
use Modules\Auction\App\Http\Controllers\Api\OrganizationAuctionController;
use Modules\Auction\App\Http\Controllers\Api\SupplierAuctionController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    // Organization Routes
    Route::prefix('organization/auctions')->group(function () {
        Route::get('/', [OrganizationAuctionController::class, 'index']);
        Route::post('/', [OrganizationAuctionController::class, 'store']);
        Route::get('/{id}', [OrganizationAuctionController::class, 'show']);
        Route::post('/{id}/accept-offer', [OrganizationAuctionController::class, 'acceptOffer']);
    });

    // Supplier Routes
    Route::prefix('supplier/auctions')->group(function () {
        Route::get('/', [SupplierAuctionController::class, 'index']); // Available auctions
        Route::get('/{id}', [SupplierAuctionController::class, 'show']);
        Route::post('/{id}/offer', [SupplierAuctionController::class, 'submitOffer']);
    });
});
