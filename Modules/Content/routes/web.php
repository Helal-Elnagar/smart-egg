<?php

use Illuminate\Support\Facades\Route;
use Modules\Content\App\Http\Controllers\Admin\BannerController;
use Modules\Content\App\Http\Controllers\Admin\FaqController;
use Modules\Content\App\Http\Controllers\Admin\PageController;
use Modules\Dashboard\App\Http\Middleware\CheckRoutePermission;

Route::prefix('tasawk')->middleware(['auth:dashboard', CheckRoutePermission::class])->name('dashboard.')->group(function () {
    Route::resource('pages', PageController::class);
    Route::delete('/pages', [PageController::class, 'bulkDestroy'])->name('pages.bulkDestroy');

    Route::resource('faqs', FaqController::class);
    Route::delete('/faqs', [FaqController::class, 'bulkDestroy'])->name('faqs.bulkDestroy');

    Route::resource('banners', BannerController::class);
    Route::delete('/banners', [BannerController::class, 'bulkDestroy'])->name('banners.bulkDestroy');
});
