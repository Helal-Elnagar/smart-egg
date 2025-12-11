<?php

namespace Modules\Dashboard\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class MarketPricesController extends Controller
{
    public function index(): View
    {
        return view('dashboard::market.index');
    }
}
