<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\App\Http\Controllers\Api\MarketController;
use Modules\Product\App\Http\Controllers\Api\ProductController;

Route::prefix('stock-market')->name('product.stock-market.')->group(function () {
    Route::get('/prices', [MarketController::class, 'pricesTable'])->name('prices');
});

// Product endpoints (not under stock-market)
Route::get('/products', [ProductController::class, 'index'])->name('product.products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('product.products.show');
