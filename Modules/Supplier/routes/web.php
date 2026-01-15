<?php

use Illuminate\Support\Facades\Route;
use Modules\Dashboard\App\Http\Middleware\CheckRoutePermission;
use Modules\Supplier\App\Http\Controllers\Admin\SupplierController as AdminSupplierController;
use Modules\Supplier\App\Http\Controllers\Admin\SupplierOrderController;

Route::prefix('tasawk')->middleware(['auth:dashboard', CheckRoutePermission::class])->name('dashboard.')->group(function () {
    Route::get('supplier-orders', [SupplierOrderController::class, 'index'])->name('supplier-orders.index');
    Route::get('supplier-orders/{id}', [SupplierOrderController::class, 'show'])->name('supplier-orders.show');
    Route::resource('suppliers', AdminSupplierController::class)->except(['show']);
    Route::get('/suppliers/{id}', [AdminSupplierController::class, 'show'])->name('suppliers.show');
    Route::post('/suppliers/{id}/approve', [AdminSupplierController::class, 'approve'])->name('suppliers.approve');
    Route::post('/suppliers/{id}/reject', [AdminSupplierController::class, 'reject'])->name('suppliers.reject');
    Route::get('/suppliers/{id}/download/{collection}', [AdminSupplierController::class, 'download'])->name('suppliers.download');

    Route::delete('/suppliers', [AdminSupplierController::class, 'bulkDestroy'])->name('suppliers.bulkDestroy');
});
