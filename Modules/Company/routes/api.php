<?php

use Illuminate\Support\Facades\Route;
use Modules\Company\App\Http\Controllers\Api\CompanyController;

Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
