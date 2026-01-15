<?php

namespace Modules\Company\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Responder;
use Modules\Company\App\Models\Company;

class CompanyController extends Controller
{
    public function index()
    {
        $items = Company::where('is_active', true)
            ->when(request('type'), function ($q) {
                $q->where('type', request('type'));
            })
            ->orderBy('name')
            ->get(['id', 'name', 'type']);

        return Responder::success($items);
    }
}
