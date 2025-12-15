<?php

use Illuminate\Support\Facades\Route;
use Modules\Company\App\Http\Controllers\Admin\CompanyController;
use Modules\Dashboard\App\Http\Middleware\CheckRoutePermission;

Route::prefix('tasawk')
    ->middleware(['auth:dashboard', CheckRoutePermission::class])
    ->name('dashboard.')
    ->group(function () {
        Route::resource('companies', CompanyController::class)->except(['show']);
        Route::delete('/companies', [CompanyController::class, 'bulkDestroy'])->name('companies.bulkDestroy');
    });
