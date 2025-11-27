<?php

use Illuminate\Support\Facades\Route;
use Modules\Notification\App\Http\Controllers\Admin\NotificationController;
use Modules\Notification\App\Http\Controllers\Admin\PushNotificationController;

Route::prefix('tasawk')
    ->middleware(['auth:dashboard', \Modules\Dashboard\App\Http\Middleware\CheckRoutePermission::class])
    ->name('dashboard.')
    ->group(function () {
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
        Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
        Route::post('/notifications/{id}/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
        Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
        Route::get('/notifications/stats', [NotificationController::class, 'stats'])->name('notifications.stats');

        Route::get('/push-notifications/create', [PushNotificationController::class, 'create'])->name('push.create');
        Route::post('/push-notifications', [PushNotificationController::class, 'store'])->name('push.store');
    });
