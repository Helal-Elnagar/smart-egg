<?php

use Illuminate\Support\Facades\Route;
use Modules\Dashboard\App\Http\Controllers\Api\BankController;

Route::get('/banks', [BankController::class, 'index'])->name('banks.index');
