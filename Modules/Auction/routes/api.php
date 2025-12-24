<?php

use Illuminate\Support\Facades\Route;
use Modules\Auction\Http\Controllers\Api\OrganizationAuctionController;
use Modules\Auction\Http\Controllers\Api\SupplierAuctionController;

Route::middleware(['auth:sanctum'])->group(function () {
    // Organization Routes
    Route::prefix('organization/auctions')->group(function () {
        Route::get('/', [OrganizationAuctionController::class, 'index']);
        Route::post('/', [OrganizationAuctionController::class, 'store']);
        Route::get('/{id}', [OrganizationAuctionController::class, 'show']);
        Route::post('/{id}/accept-offer', [OrganizationAuctionController::class, 'acceptOffer']);
        Route::post('/{id}/received', [OrganizationAuctionController::class, 'markReceived']);
        Route::post('/{id}/confirm-payment', [OrganizationAuctionController::class, 'confirmPayment']);
        Route::post('/{id}/cancel', [OrganizationAuctionController::class, 'cancel']);
    });

    // Supplier Routes
    Route::prefix('supplier/auctions')->group(function () {
        Route::get('/', [SupplierAuctionController::class, 'index']); // Available auctions
        Route::get('/{id}', [SupplierAuctionController::class, 'show']);
        Route::post('/{id}/offer', [SupplierAuctionController::class, 'submitOffer']);
        Route::post('/{id}/mark-processing', [SupplierAuctionController::class, 'markPaidAndProcessing']);
    });
});
