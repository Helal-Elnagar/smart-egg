<?php

namespace Modules\Content\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Responder;
use Modules\Content\Models\Faq;

class FaqController extends Controller
{
    public function index()
    {
        $items = Faq::query()->where('is_active', true)->orderBy('sort_order')->get();

        return Responder::success($items);
    }
}
