<?php

use Illuminate\Support\Facades\Route;
use Modules\Dashboard\App\Http\Controllers\ActivityLogController;
use Modules\Dashboard\App\Http\Controllers\CityController;
use Modules\Dashboard\App\Http\Controllers\ContactUsController;
use Modules\Dashboard\App\Http\Controllers\CountryController;
// Dashboard controller moved to Admin module
use Modules\Dashboard\App\Http\Controllers\IntegrationsController;
use Modules\Dashboard\App\Http\Controllers\MarketPricesController;
use Modules\Dashboard\App\Http\Controllers\OrderController;
use Modules\Dashboard\App\Http\Controllers\PaymentMethodController;
use Modules\Dashboard\App\Http\Controllers\ProfileController;
use Modules\Dashboard\App\Http\Controllers\RegionController;
use Modules\Dashboard\App\Http\Controllers\RoleController;
use Modules\Dashboard\App\Http\Controllers\StaticPageController;
use Modules\Dashboard\Http\Controllers\ReasonController;

// Authentication routes moved to Admin module

Route::prefix('tasawk')->middleware(['auth:dashboard', \Modules\Dashboard\App\Http\Middleware\CheckRoutePermission::class])->name('dashboard.')->group(function () {
    // Dashboard routes moved to Admin module

    // Notifications moved to Notification module
    // Push Notifications moved to Notification module

    // Groups and Roles
    Route::resource('roles', RoleController::class)->except('show');
    Route::delete('/roles', [RoleController::class, 'bulkDestroy'])->name('roles.bulkDestroy');

    // Admin routes moved to Admin module

    // Category moved to Category module

    Route::resource('contact-us', ContactUsController::class);

    // Pages moved to Content module
    // FAQs moved to Content module
    // Banners moved to Content module

    // Payment Methods (only image can be changed)
    Route::get('/payment-methods', [PaymentMethodController::class, 'index'])->name('payment_methods.index');
    Route::get('/payment-methods/{id}/edit', [PaymentMethodController::class, 'edit'])->name('payment_methods.edit');
    Route::put('/payment-methods/{id}', [PaymentMethodController::class, 'update'])->name('payment_methods.update');

    // Banks CRUD
    Route::resource('banks', \Modules\Dashboard\App\Http\Controllers\BankController::class)->except(['show']);
    Route::delete('/banks', [\Modules\Dashboard\App\Http\Controllers\BankController::class, 'bulkDestroy'])->name('banks.bulkDestroy');

    // Reasons
    Route::resource('reasons', ReasonController::class)->except('show');
    Route::delete('/reasons', [ReasonController::class, 'bulkDestroy'])->name('reasons.bulkDestroy');

    // Orders
    Route::resource('orders', OrderController::class);
    Route::delete('/orders', [OrderController::class, 'bulkDestroy'])->name('orders.bulkDestroy');

    // System Activity Log
    Route::get('/activity', [ActivityLogController::class, 'index'])->name('activity.index');

    // Users moved to User module
    Route::get('/settings/integrations', [IntegrationsController::class, 'index'])->name('integrations.index');
    Route::put('/settings/integrations', [IntegrationsController::class, 'update'])->name('integrations.update');

    // Settings moved to Admin module

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // City
    Route::prefix('cities')->name('cities.')->group(function () {
        Route::get('/', [CityController::class, 'index'])->name('index');
        Route::get('/create', [CityController::class, 'create'])->name('create');
        Route::post('/', [CityController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [CityController::class, 'edit'])->name('edit');
        Route::put('/{id}', [CityController::class, 'update'])->name('update');
        Route::delete('/', [CityController::class, 'bulkDestroy'])->name('bulkDestroy');
        Route::delete('/{id}', [CityController::class, 'destroy'])->name('destroy');
        // JSON endpoint for regions by country (dependent dropdowns)
        Route::get('/regions', [CityController::class, 'regions'])->name('regions');
        Route::get('/region-by-city', [CityController::class, 'regionByCity'])->name('regionByCity');
    });

    Route::get('/market-prices', [MarketPricesController::class, 'index'])->name('market.prices');

    // Country
    Route::prefix('countries')->name('countries.')->group(function () {
        Route::get('/', [CountryController::class, 'index'])->name('index');
        Route::get('/create', [CountryController::class, 'create'])->name('create');
        Route::post('/', [CountryController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [CountryController::class, 'edit'])->name('edit');
        Route::put('/{id}', [CountryController::class, 'update'])->name('update');
        Route::delete('/', [CountryController::class, 'bulkDestroy'])->name('bulkDestroy');
        Route::delete('/{id}', [CountryController::class, 'destroy'])->name('destroy');
    });

    // Region
    Route::prefix('regions')->name('regions.')->group(function () {
        Route::get('/', [RegionController::class, 'index'])->name('index');
        Route::get('/create', [RegionController::class, 'create'])->name('create');
        Route::post('/', [RegionController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [RegionController::class, 'edit'])->name('edit');
        Route::put('/{id}', [RegionController::class, 'update'])->name('update');
        Route::delete('/', [RegionController::class, 'bulkDestroy'])->name('bulkDestroy');
        Route::delete('/{id}', [RegionController::class, 'destroy'])->name('destroy');
    });

});

Route::get('/page/{slug}', [StaticPageController::class, 'show'])
    ->name('static.page');
