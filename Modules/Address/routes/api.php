<?php

use Illuminate\Support\Facades\Route;
use Modules\Address\Http\Controllers\Api\AddressController;

Route::middleware(['api', 'auth:sanctum'])->group(function () {
    Route::get('/addresses', [AddressController::class, 'index'])->name('address.index');
    Route::post('/addresses', [AddressController::class, 'store'])->name('address.store');
    Route::get('/addresses/{id}', [AddressController::class, 'show'])->name('address.show');
    Route::put('/addresses/{id}', [AddressController::class, 'update'])->name('address.update');
    Route::delete('/addresses/{id}', [AddressController::class, 'destroy'])->name('address.destroy');
});
