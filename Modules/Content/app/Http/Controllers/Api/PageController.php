<?php

namespace Modules\Content\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Responder;
use Modules\Content\Models\Page;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::query()->where('is_active', true)->latest()->get();

        return Responder::success($pages);
    }

    public function show(string $slug)
    {
        $page = Page::where('slug', $slug)->where('is_active', true)->first();
        if (! $page) {
            return Responder::error(null, __('apis.not_found'), 404);
        }

        return Responder::success($page);
    }
}
