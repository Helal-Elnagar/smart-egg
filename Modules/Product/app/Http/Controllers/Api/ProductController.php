<?php

namespace Modules\Product\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Responder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
                    $type = $request->product_type;
                    if (is_string($type) && str_contains($type, ',')) {
                        $type = explode(',', $type);
                    }

                    if (is_array($type)) {
                        $q->whereIn('product_type', $type);
                    } else {
                        $q->where('product_type', $type);
                    }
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
        $validated = $request->validate([
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'product_type' => ['nullable', 'in:egg,meat,organics'],
            'search' => ['nullable', 'string'],
            'q' => ['nullable', 'string'],
            'name' => ['nullable', 'string'],
        ]);

        $supplierId = (int) $validated['supplier_id'];
        $search = $request->input('search') ?? $request->input('q') ?? $request->input('name');
        $type = $validated['product_type'] ?? null;

        $baseVariants = ProductVariant::query()
            ->with(['product', 'variant'])
            ->where('is_active', true)
            ->where('is_available', true)
            ->whereNull('supplier_id')
            ->whereHas('product', function ($q) use ($type, $search) {
                $q->where('is_active', true);
                if ($type) {
                    $q->where('product_type', $type);
                }
                if ($search) {
                    $q->where('name', 'like', '%'.$search.'%');
                }
            })
            ->get();

        $grouped = $baseVariants->groupBy('product_id')->map(function ($variants, $productId) use ($supplierId) {
            $product = $variants->first()->product;

            $mappedVariants = $variants->map(function ($pv) use ($supplierId) {
                $supplierPv = ProductVariant::query()
                    ->where('product_id', $pv->product_id)
                    ->where('variant_id', $pv->variant_id)
                    ->where('supplier_id', $supplierId)
                    ->first();

                return [
                    'variant_id' => $pv->variant_id,
                    'variant_name' => $pv->variant?->name,
                    'supplier_has_price' => $supplierPv !== null,
                    'supplier_price' => $supplierPv ? (float) $supplierPv->price : null,
                    'units_per_package' => $pv->units_per_package,
                    'items_per_unit' => $pv->items_per_unit,
                    'weight' => $pv->weight,
                ];
            })->values();

            return [
                'product_id' => $productId,
                'product_name' => $product?->name,
                'image_url' => $product?->image_url,
                'variants' => $mappedVariants,
            ];
        })->values();

        return Responder::success($grouped, __('apis.success'));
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
