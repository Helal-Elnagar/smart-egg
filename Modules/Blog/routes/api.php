<?php

use Illuminate\Support\Facades\Route;
use Modules\Blog\App\Http\Controllers\Api\BlogController;
use Modules\Blog\App\Http\Controllers\Api\BlogInteractionController;

// Route::prefix('v1')->group(function () {
Route::middleware(['OptionalSanctumMiddleware'])->group(function () {

    Route::get('blogs', [BlogController::class, 'index'])
        ->name('blogs.index');

    Route::get('blogs/{id}', [BlogController::class, 'show'])
        ->name('blogs.show');
});

Route::middleware(['auth:sanctum'])->group(function () {

    Route::post('blogs/{id}/like', [BlogInteractionController::class, 'storeLike'])
        ->name('blogs.like');

    Route::post('blogs/{id}/comments', [BlogInteractionController::class, 'storeComment'])
        ->name('blogs.comments.store');
});
// });
