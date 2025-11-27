<?php

use Illuminate\Support\Facades\Route;
use Modules\Category\App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use Modules\Dashboard\App\Http\Middleware\CheckRoutePermission;

// Admin dashboard routes (migrated from Dashboard module)
Route::prefix('tasawk')->middleware(['auth:dashboard', CheckRoutePermission::class])->name('dashboard.')->group(function () {
    Route::resource('categories', AdminCategoryController::class);
    Route::delete('/categories', [AdminCategoryController::class, 'bulkDestroy'])->name('categories.bulkDestroy');
});

// Public routes not defined here
