<?php

use Illuminate\Support\Facades\Route;
use Modules\Setting\App\Http\Controllers\CitiesController;
use Modules\Setting\App\Http\Controllers\ContactUsController;
use Modules\Setting\App\Http\Controllers\SettingController;

Route::group(['middleware' => ['OptionalSanctumMiddleware']], function () {
    Route::resource('contact-us', ContactUsController::class)
        ->only(['store']);

    Route::resource('settings', SettingController::class)
        ->only('show');
    Route::get('fees', [SettingController::class, 'fees'])->name('settings.fees');

    Route::get('notifications', action: [SettingController::class,       'getNotifications']);
    Route::get('notitications/read/{notification_id}', [SettingController::class,       'markNotificationAsRead']);
    Route::get('notifications/mark-as-read', [SettingController::class,       'MarkAsReadNotifications']);
    Route::delete('notifications', [SettingController::class,       'deleteNotifications']);
    Route::delete('notification/{notification_id}', [SettingController::class, 'deleteNotificationById']);
    Route::get('banners', [SettingController::class, 'banners']);
    Route::get('reasons', [SettingController::class, 'reasons']);
    Route::get('payment-methods',[SettingController::class, 'paymentMethods']);
     Route::get('contact-info', [SettingController::class, 'getContactInfo']);
    Route::get('social-media', [SettingController::class, 'getSocialMedia']);
    Route::get('faq', [SettingController::class, 'getFaqs']);

});

Route::middleware(['auth:sanctum'])->group(function () {
   
    Route::delete('account/delete', [SettingController::class, 'deleteAccount']);
    Route::patch('change-lang'                            ,[SettingController::class,       'changeLang']);
    Route::patch('switch-notify'                          ,[SettingController::class,       'switchNotificationStatus']);
    Route::patch('update-notify', [SettingController::class, 'updateNotify']);
});

Route::get('region', [CitiesController::class, 'Region']);
Route::get('cities', [CitiesController::class, 'Cities']);
Route::get('district', [CitiesController::class, 'District']);

