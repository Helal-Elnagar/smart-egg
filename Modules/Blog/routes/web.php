<?php

use Illuminate\Support\Facades\Route;
use Modules\Blog\App\Http\Controllers\Admin\BlogController;
use Modules\Dashboard\App\Http\Middleware\CheckRoutePermission;

Route::prefix('tasawk')
    ->middleware(['auth:dashboard', CheckRoutePermission::class])
    ->name('dashboard.')
    ->group(function () {
        Route::resource('blogs', BlogController::class)->except(['show']);
        Route::delete('/blogs', [BlogController::class, 'bulkDestroy'])->name('blogs.bulkDestroy');
    });
