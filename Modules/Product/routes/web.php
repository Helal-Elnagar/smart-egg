<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\App\Http\Controllers\Admin\ProductController;
use Modules\Product\App\Http\Controllers\Admin\ProductPriceController;

Route::prefix('tasawk')->middleware(['auth:dashboard', \Modules\Dashboard\App\Http\Middleware\CheckRoutePermission::class])->name('product.')->group(function () {

    Route::resource('products', ProductController::class);
    Route::delete('/products', [ProductController::class, 'bulkDestroy'])->name('products.bulkDestroy');

    Route::get('/products/{id}/prices', [ProductPriceController::class, 'index'])->name('products.prices.index');
    Route::post('/products/{id}/prices', [ProductPriceController::class, 'store'])->name('products.prices.store');
    Route::post('/products/{id}/prices/units', [ProductPriceController::class, 'updateUnits'])->name('products.prices.units.update');

});
