<?php

namespace Modules\Content\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Responder;
use Modules\Content\Models\Banner;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::where('is_active', 1)->latest()->get();

        return Responder::success($banners);
    }
}
