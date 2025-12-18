<?php

namespace Modules\Product\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Responder;
use Illuminate\Http\Request;
use Modules\Product\App\Http\Resources\ProductVariantResource;
use Modules\Product\Services\FavoriteService;

class FavoriteController extends Controller
{
    public function __construct(protected FavoriteService $service) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $favorites = $this->service->getFavorites($user);
        
        $variants = $favorites->map(function ($fav) {
            return $fav->productVariant;
        });
        
        return Responder::success(ProductVariantResource::collection($variants), __('apis.success'));
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'product_variant_id' => 'required|exists:product_variants,id',
        ]);

        try {
            $result = $this->service->toggleFavorite($request->user(), $request->product_variant_id);
            return Responder::success(['status' => $result['status']], $result['message']);
        } catch (\Exception $e) {
            return Responder::error(null, $e->getMessage(), 404);
        }
    }
}
