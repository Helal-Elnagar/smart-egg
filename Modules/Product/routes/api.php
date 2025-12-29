<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\App\Http\Controllers\Api\FavoriteController;
use Modules\Product\App\Http\Controllers\Api\MarketController;
use Modules\Product\App\Http\Controllers\Api\ProductController;

Route::prefix('stock-market')->name('product.stock-market.')->group(function () {
    Route::get('/prices', [MarketController::class, 'pricesTable'])->name('prices');
    Route::get('/cards', [MarketController::class, 'pricesCards'])->name('cards');
    Route::get('/supplier-prices', [MarketController::class, 'supplierPricesTable'])->name('supplier.prices');
    Route::get('/supplier-cards', [MarketController::class, 'supplierCards'])->name('supplier.cards');
});

// Product endpoints
Route::middleware(['OptionalSanctumMiddleware'])->group(function () {
    Route::get('/products', [ProductController::class, 'index'])->name('product.products.index');
    Route::get('organization/products', [ProductController::class, 'variantsWithSupplier'])->name('product.products.supplier_variants.index');
    Route::get('/products/{id}', [ProductController::class, 'show'])->name('product.products.show');
});

// Favorites (Protected)
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('product.favorites.index');
    Route::post('/favorites/toggle', [FavoriteController::class, 'toggle'])->name('product.favorites.toggle');
});
