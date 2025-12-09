<?php

use Illuminate\Support\Facades\Route;
use Modules\Dashboard\App\Http\Middleware\CheckRoutePermission;
use Modules\Organiztion\App\Http\Controllers\Admin\OrganizationController;

Route::prefix('tasawk')
    ->middleware(['auth:dashboard', CheckRoutePermission::class])
    ->name('dashboard.')
    ->group(function () {
        Route::resource('organizations', OrganizationController::class);
        Route::delete('/organizations', [OrganizationController::class, 'bulkDestroy'])->name('organizations.bulkDestroy');

        Route::get('/organizations/pending', [OrganizationController::class, 'pending'])->name('organizations.pending');
        Route::get('/organizations/approved', [OrganizationController::class, 'approved'])->name('organizations.approved');
        Route::get('/organizations/rejected', [OrganizationController::class, 'rejected'])->name('organizations.rejected');

        Route::post('/organizations/{id}/approve', [OrganizationController::class, 'approve'])->name('organizations.approve');
        Route::post('/organizations/{id}/reject', [OrganizationController::class, 'reject'])->name('organizations.reject');

        Route::get('/organizations/{id}/download/{collection}', [OrganizationController::class, 'download'])->name('organizations.download');
    });
