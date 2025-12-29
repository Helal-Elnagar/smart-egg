<?php

namespace Modules\Product\App\Http\Controllers\Api;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Responder;
use Illuminate\Http\Request;
use Modules\Product\App\Http\Resources\ProductVariantResource;
use Modules\Product\Models\ProductVariant;
use Modules\Product\Services\ProductService;

class ProductController extends Controller
{
    public function __construct(protected ProductService $service) {}


public function index(Request $request)
{
    $search = $request->input('search')
        ?? $request->input('q')
        ?? $request->input('name');

    $query = ProductVariant::query()
        ->with(['product', 'variant'])
        ->where('is_active', true)
        ->where('is_available', true)
        ->whereNull('supplier_id')
        ->whereHas('product', function ($q) use ($request, $search) {
            $q->where('is_active', true);

            if ($search) {
                $q->where('name', 'like', '%'.$search.'%');
            }

            if ($request->has('product_type')) {
                $q->where('product_type', $request->product_type);
            }
        });

    if ($request->sort_by === 'most_order') {
        $query->join('order_items', 'order_items.product_id', '=', 'product_variants.product_id')
            ->select('product_variants.*', DB::raw('COUNT(order_items.id) as orders_count'))
            ->groupBy('product_variants.id')
            ->orderByDesc('orders_count');
    } else {
        $sortDirection = $request->input('sort_direction', 'desc');
        if (! in_array(strtolower($sortDirection), ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }
        $query->orderBy('created_at', $sortDirection);
    }

    return Responder::success(
        ProductVariantResource::collection($query->get()),
        __('apis.success')
    );
}


public function variantsWithSupplier(Request $request)
{
    $search = $request->input('search')
        ?? $request->input('q')
        ?? $request->input('name');

    $query = ProductVariant::query()
        ->with(['product', 'variant'])
        ->where('is_active', true)
        ->where('is_available', true)
        ->whereNotNull('supplier_id')
        ->whereHas('product', function ($q) use ($request, $search) {
            $q->where('is_active', true);

            if ($search) {
                $q->where('name', 'like', '%'.$search.'%');
            }

            if ($request->has('product_type')) {
                $q->where('product_type', $request->product_type);
            }
        });

    if ($request->sort_by === 'most_order') {
        $query->join('order_items', 'order_items.product_id', '=', 'product_variants.product_id')
            ->select('product_variants.*', DB::raw('COUNT(order_items.id) as orders_count'))
            ->groupBy('product_variants.id')
            ->orderByDesc('orders_count');
    } else {
        $sortDirection = $request->input('sort_direction', 'desc');
        if (! in_array(strtolower($sortDirection), ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }
        $query->orderBy('created_at', $sortDirection);
    }

    return Responder::success(
        ProductVariantResource::collection($query->get()),
        __('apis.success')
    );
}

    public function show($id)
    {
        $variant = ProductVariant::with(['product', 'variant'])
            ->where('is_active', true)
            ->whereNull('supplier_id')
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
