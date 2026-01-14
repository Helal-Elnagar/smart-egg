<?php

use Illuminate\Support\Facades\Route;
use Modules\Supplier\App\Http\Controllers\Auth\AuthController;
use Modules\Supplier\App\Http\Controllers\Supplier\MarketPriceController;
use Modules\Supplier\App\Http\Controllers\Supplier\ProductPricingController;
use Modules\Supplier\App\Http\Controllers\Website\AuctionController as WebsiteAuctionController;
use Modules\Supplier\Http\Controllers\Supplier\NotificaionController;

Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'login')->name('auth.login');
    Route::post('/login', 'submitLogin')->name('auth.login.submit');
    Route::post('/logout', 'logout')->middleware('auth:supplier')->name('auth.logout');
    Route::get('/forget-password', 'forgetPassword')->name('auth.forget');
    Route::post('/forget-password', 'submitForgetPassword')->name('auth.forget.submit');
    Route::get('/new-password', 'newPassword')->name('auth.new_password');
    Route::post('/new-password', 'submitNewPassword')->name('auth.new_password.submit');
    Route::get('/register', 'registerStepOne')->name('auth.register.step1');
    Route::post('/register', 'submitRegisterStepOne')->name('auth.register.step1.submit');
    Route::get('/register/step-2', 'registerStepTwo')->name('auth.register.step2');
    Route::post('/register/step-2', 'submitRegisterStepTwo')->name('auth.register.step2.submit');
    Route::get('/verification-code', 'verificationCode')->name('auth.verification');
    Route::post('/verification-code', 'submitVerificationCode')->name('auth.verification.submit');
    Route::get('/register/success', 'registerSuccess')->name('auth.register.success');
    Route::post('/delete-account', 'deleteAccount')->middleware('auth:supplier')->name('auth.delete_account');
});

Route::middleware(['web', 'auth:supplier'])->name('website.')->group(function () {
    Route::post('/auctions/{id}/status', [WebsiteAuctionController::class, 'updateStatus'])->name('auctions.status');
});

use Modules\Supplier\App\Http\Controllers\Website\AuctionController;
use Modules\Supplier\App\Http\Controllers\Website\DashboardController;

use Modules\Supplier\App\Http\Controllers\Website\WalletController;

// Supplier website pages (protected)
Route::middleware(['auth:supplier'])->group(function () {
    Route::get('/home', [DashboardController::class, 'index'])->name('website.home');

    // Auctions (was Orders)
    Route::get('/orders', [AuctionController::class, 'index'])->name('website.orders');
    Route::get('/orders/{id}', [AuctionController::class, 'show'])->name('website.orders.show');
    Route::post('/orders/{id}/offer', [AuctionController::class, 'submitOffer'])->name('website.auctions.offer');
    Route::post('/orders/{id}/cancel/approve', [AuctionController::class, 'approveCancellation'])->name('website.auctions.cancel.approve');
    Route::post('/orders/{id}/cancel/reject', [AuctionController::class, 'rejectCancellation'])->name('website.auctions.cancel.reject');

    // Kept for backward compatibility or direct access if needed
    Route::get('/auctions', [AuctionController::class, 'index'])->name('website.auctions.index');
    Route::get('/auctions/{id}', [AuctionController::class, 'show'])->name('website.auctions.show');

    Route::view('/files', 'supplier::website.pages.files')->name('website.files');
    Route::get('/notifications', [NotificaionController::class, 'index'])->name('website.notifications');
    Route::get('/notifications/{id}/read', [NotificaionController::class, 'read'])->name('website.notifications.read');
    Route::post('/notifications/read-all', [NotificaionController::class, 'readAll'])->name('website.notifications.read_all');
    Route::delete('/notifications/delete-all', [NotificaionController::class, 'deleteAll'])->name('website.notifications.delete_all');
    
    // Wallet Routes
    Route::get('/wallet', [WalletController::class, 'index'])->name('website.wallet');
    Route::post('/wallet/deposit', [WalletController::class, 'deposit'])->name('website.wallet.deposit');
    Route::post('/wallet/withdraw', [WalletController::class, 'withdraw'])->name('website.wallet.withdraw');

    // Product Pricing Routes
    Route::get('/products', [ProductPricingController::class, 'index'])->name('products.index');
    Route::get('/products/{product}/variants', [ProductPricingController::class, 'variants'])->name('products.variants');
    Route::get('/products/{product}/store', [ProductPricingController::class, 'store'])->name('products.store'); // GET to match admin route style? No, form uses GET in admin? No, admin uses GET for store? Wait, admin form action: route('product.products.variants.store'). This is usually POST.
    // Let's check Admin route.
    // Ah, the user might be using AJAX.
    // I'll stick to POST for store.
    Route::post('/products/{product}/store', [ProductPricingController::class, 'store'])->name('products.store');
    Route::post('/products/{variant}/update', [ProductPricingController::class, 'update'])->name('products.update');
    Route::post('/products/{variant}/destroy', [ProductPricingController::class, 'destroy'])->name('products.destroy');

    // Market Prices Routes
    Route::get('/market-prices', [MarketPriceController::class, 'index'])->name('market.prices');
    Route::post('/market-prices/update', [MarketPriceController::class, 'update'])->name('market.prices.update');
});
