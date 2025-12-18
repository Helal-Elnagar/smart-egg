<?php

namespace Modules\Product\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Responder;
use Illuminate\Http\Request;
use Modules\Product\App\Http\Resources\ProductDetailsResource;
use Modules\Product\App\Http\Resources\ProductVariantResource;
use Modules\Product\Models\ProductVariant;
use Modules\Product\Services\ProductService;

class ProductController extends Controller
{
    public function __construct(protected ProductService $service) {}

    public function index(Request $request)
    {
        $query = ProductVariant::query()
            ->with(['product', 'variant'])
            ->where('is_active', true)
            ->where('is_available', true)
            ->whereHas('product', function ($q) use ($request) {
                $q->where('is_active', true);
                
                if ($request->has('name')) {
                    $q->where('name', 'like', '%' . $request->name . '%');
                }
                
                if ($request->has('product_type')) {
                    $q->where('product_type', $request->product_type);
                }
            });

        // Sorting
        $sortDirection = $request->input('sort_direction', 'desc');
        if (!in_array(strtolower($sortDirection), ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }
        $query->orderBy('created_at', $sortDirection);

        // Pagination
        $variants = $query->paginate($request->per_page ?? 15);

        return Responder::success(ProductVariantResource::collection($variants), __('apis.success'));
    }

    public function show($id)
    {
        $variant = ProductVariant::with(['product', 'variant'])
            ->where('is_active', true)
            ->find($id);

        if (! $variant || ! $variant->product->is_active) {
            return Responder::error(null, __('Item Not Found'), 404);
        }

        return Responder::success(new ProductVariantResource($variant), __('apis.success'));
    }

    public function latestOffers()
    {
        $products = ProductIndexResource::collection(
            $this->service->latestOffers()->where('is_active', 1)
        );

        return Responder::success($products, __('apis.success'));
    }
}
