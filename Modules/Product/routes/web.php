<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\App\Http\Controllers\Admin\ProductController;

Route::prefix('tasawk')->middleware(['auth:dashboard', \Modules\Dashboard\App\Http\Middleware\CheckRoutePermission::class])->name('product.')->group(function () {

    Route::resource('products', ProductController::class);
    Route::delete('/products', [ProductController::class, 'bulkDestroy'])->name('products.bulkDestroy');

});
