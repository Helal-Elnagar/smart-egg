<?php

use Illuminate\Support\Facades\Route;
use Modules\Dashboard\App\Http\Middleware\CheckRoutePermission;
use Modules\Stores\App\Http\Controllers\Admin\StoreController;

Route::prefix('tasawk')
    ->middleware(['auth:dashboard', CheckRoutePermission::class])
    ->name('dashboard.')
    ->group(function () {
        Route::resource('stores', StoreController::class);
        Route::delete('/stores', [StoreController::class, 'bulkDestroy'])->name('stores.bulkDestroy');

        Route::get('/stores/pending', [StoreController::class, 'pending'])->name('stores.pending');
        Route::get('/stores/approved', [StoreController::class, 'approved'])->name('stores.approved');
        Route::get('/stores/rejected', [StoreController::class, 'rejected'])->name('stores.rejected');

        Route::post('/stores/{id}/approve', [StoreController::class, 'approve'])->name('stores.approve');
        Route::post('/stores/{id}/reject', [StoreController::class, 'reject'])->name('stores.reject');
    });
