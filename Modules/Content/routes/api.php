<?php

use Illuminate\Support\Facades\Route;
use Modules\Content\App\Http\Controllers\Api\BannerController;
use Modules\Content\App\Http\Controllers\Api\FaqController;
use Modules\Content\App\Http\Controllers\Api\PageController;

Route::prefix('content')->name('content.')->group(function () {
    Route::get('banners', [BannerController::class, 'index'])->name('banners.index');
    Route::get('faqs', [FaqController::class, 'index'])->name('faqs.index');
    Route::get('pages', [PageController::class, 'index'])->name('pages.index');
    Route::get('pages/{slug}', [PageController::class, 'show'])->name('pages.show');
});
