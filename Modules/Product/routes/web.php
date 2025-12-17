<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\App\Http\Controllers\Admin\ProductController;
use Modules\Product\App\Http\Controllers\Admin\VariantController;
use Modules\Product\App\Http\Controllers\Admin\MarketPriceController;
use Modules\Product\App\Http\Controllers\Admin\MarketObservationController;

Route::prefix('tasawk')->middleware(['auth:dashboard', \Modules\Dashboard\App\Http\Middleware\CheckRoutePermission::class])->name('product.')->group(function () {

    // Market Prices
    Route::get('/market-prices', [MarketPriceController::class, 'index'])->name('market.prices');
    Route::post('/market-prices', [MarketPriceController::class, 'update'])->name('market.prices.update');
    
    // Market Observation
    Route::get('/market-observation', [MarketObservationController::class, 'index'])->name('market.observation');

    Route::resource('products', ProductController::class);
    Route::delete('/products', [ProductController::class, 'bulkDestroy'])->name('products.bulkDestroy');

    // Variants Routes
    Route::get('/products/{product}/variants', [VariantController::class, 'index'])->name('products.variants.index');
    Route::post('/products/{product}/variants', [VariantController::class, 'store'])->name('products.variants.store');
    Route::put('/variants/{variant}', [VariantController::class, 'update'])->name('variants.update');
    Route::delete('/variants/{variant}', [VariantController::class, 'destroy'])->name('variants.destroy');
    Route::post('/variants/{variant}/toggle-status', [VariantController::class, 'toggleStatus'])->name('variants.toggle-status');

});
