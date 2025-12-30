<?php

namespace Modules\Supplier\App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Product\Models\Product;
use Modules\Product\Models\ProductVariant;
use Modules\Supplier\Models\Supplier;

class ProductPricingController extends Controller
{
    /**
     * Display a listing of the products.
     */
    public function index(Request $request)
    {
        $productType = $request->input('product_type', 'egg');

        $products = Product::where('product_type', $productType)
            ->where('is_active', true)
            ->paginate(10);

        return view('supplier::website.products.index', compact('products', 'productType'));
    }

    /**
     * Get variants for a product (HTML partial).
     */
    public function variants(Product $product)
    {
        $supplier = auth('supplier')->user();

        // 1. Get ONLY Supplier Variants (ignore Admin variants)
        $variants = ProductVariant::where('product_id', $product->id)
            ->where('supplier_id', $supplier->id)
            ->with('variant')
            ->latest()
            ->get();

        // 2. Get Available Variants (Catalog) that Supplier hasn't added yet
        $usedVariantIds = $variants->pluck('variant_id');

        // Filter: Only allow variants that Admin has already priced (supplier_id is NULL)
        $adminPricedVariantIds = ProductVariant::where('product_id', $product->id)
            ->whereNull('supplier_id')
            ->pluck('variant_id');

        $availableVariants = \Modules\Product\Models\Variant::where('type', $product->product_type)
            ->where('is_active', true)
            ->whereNotIn('id', $usedVariantIds)
            ->whereIn('id', $adminPricedVariantIds)
            ->get();

        return view('supplier::website.products.partials.variants-list', compact('product', 'variants', 'availableVariants'));
    }

    /**
     * Store a new supplier variant.
     */
    public function store(Request $request, Product $product)
    {
        // Validation logic based on product type
        $rules = [
            'variant_id' => 'required|exists:variants,id',
            'price' => 'required|numeric|min:0',
        ];

        if ($product->product_type === 'egg') {
            $rules['units_per_package'] = 'required|integer|min:1'; // Trays per carton
            $rules['items_per_unit'] = 'required|integer|min:1'; // Eggs per tray
        } elseif ($product->product_type === 'meat') {
            $rules['weight'] = 'required|numeric|min:0'; // Carton Weight
            $rules['units_per_package'] = 'required|integer|min:1'; // Trays/Bags count
        } elseif ($product->product_type === 'organics') {
            $rules['weight'] = 'required|numeric|min:0'; // Bag Weight
        }

        $validated = $request->validate($rules);
        $supplier = auth('supplier')->user();

        // Check uniqueness for this supplier
        if (ProductVariant::where('product_id', $product->id)
            ->where('supplier_id', $supplier->id)
            ->where('variant_id', $validated['variant_id'])
            ->exists()) {
            return response()->json(['errors' => ['variant_id' => [__('You have already added this variant.')]]], 422);
        }

        // Prepare data
        $data = [
            'product_id' => $product->id,
            'supplier_id' => $supplier->id,
            'variant_id' => $validated['variant_id'],
            'price' => $validated['price'],
            'total_price' => $validated['price'], // Logic might need adjustment
            'is_active' => true,
            'is_available' => true,
            'weight' => $validated['weight'] ?? null,
            'units_per_package' => $validated['units_per_package'] ?? null,
            'items_per_unit' => $validated['items_per_unit'] ?? null,
        ];

        $supplierVariant = ProductVariant::create($data);

        activity()
            ->performedOn($supplierVariant)
            ->causedBy($supplier)
            ->withProperties($data)
            ->log('Supplier created product variant');

        return response()->json([
            'message' => __('Variant added successfully'),
            'html' => $this->variants($product)->render(), // Reuse the variants method to return the view
        ]);
    }

    /**
     * Delete a supplier variant.
     */
    public function destroy(ProductVariant $variant)
    {
        $supplier = auth('supplier')->user();

        // Security check: Ensure this variant belongs to the supplier
        if ($variant->supplier_id !== $supplier->id) {
            abort(403);
        }

        $product = $variant->product;
        $variant->delete();

        activity()
            ->performedOn($variant)
            ->causedBy($supplier)
            ->log('Supplier deleted product variant');

        return response()->json([
            'message' => __('Variant deleted successfully'),
            'html' => $this->variants($product)->render(),
        ]);
    }

    /**
     * Update an existing supplier variant.
     */
    public function update(Request $request, ProductVariant $variant)
    {
        $supplier = auth('supplier')->user();

        // Security check
        if ($variant->supplier_id !== $supplier->id) {
            abort(403);
        }

        $product = $variant->product;

        // Validation logic
        $rules = [
            'price' => 'required|numeric|min:0',
        ];

        if ($product->product_type === 'egg') {
            $rules['units_per_package'] = 'required|integer|min:1';
            $rules['items_per_unit'] = 'required|integer|min:1';
        } elseif ($product->product_type === 'meat') {
            $rules['weight'] = 'required|numeric|min:0';
            $rules['units_per_package'] = 'required|integer|min:1';
        } elseif ($product->product_type === 'organics') {
            $rules['weight'] = 'required|numeric|min:0';
        }

        $validated = $request->validate($rules);

        $variant->update([
            'price' => $validated['price'],
            'total_price' => $validated['price'],
            'weight' => $validated['weight'] ?? null,
            'units_per_package' => $validated['units_per_package'] ?? null,
            'items_per_unit' => $validated['items_per_unit'] ?? null,
        ]);

        activity()
            ->performedOn($variant)
            ->causedBy($supplier)
            ->withProperties($validated)
            ->log('Supplier updated product variant');

        return response()->json([
            'message' => __('Variant updated successfully'),
            'html' => $this->variants($product)->render(),
        ]);
    }
}
