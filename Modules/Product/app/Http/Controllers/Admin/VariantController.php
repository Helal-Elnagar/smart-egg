<?php

namespace Modules\Product\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Product\Models\Product;
use Modules\Product\Models\ProductVariant;
use Modules\Product\Models\Variant;

class VariantController extends Controller
{
    /**
     * Get variants for a product (HTML partial or JSON).
     */
    public function index(Product $product)
    {
        $variants = $product->variants()->whereNull('supplier_id')->with('variant')->latest()->get();
        // Get available variants (Catalog) for dropdown
        $usedVariantIds = $product->variants()->whereNull('supplier_id')->pluck('variant_id');
        $availableVariants = Variant::where('type', $product->product_type)
            ->where('is_active', true)
            ->whereNotIn('id', $usedVariantIds)
            ->get();

        return view('product::products.partials.variants-list', compact('product', 'variants', 'availableVariants'));
    }

    /**
     * Store a new variant.
     */
    public function store(Request $request, Product $product)
    {
        // Validation
        $rules = [
            'variant_id' => 'required|exists:variants,id',
            'is_active' => 'nullable|boolean',
            'is_available' => 'nullable|boolean',
        ];

        if ($product->product_type === 'egg') {
            $rules['units_per_package'] = 'required|integer'; // Trays per carton
            $rules['items_per_unit'] = 'required|integer'; // Eggs per tray
            $rules['price'] = 'required|numeric|min:0'; // Price per carton
        } elseif ($product->product_type === 'meat') {
            $rules['weight'] = 'required|numeric|min:0'; // Carton Weight
            $rules['units_per_package'] = 'required|integer'; // Trays/Bags count
            $rules['price'] = 'required|numeric|min:0'; // Price per Kg
        } elseif ($product->product_type === 'organics') {
            $rules['weight'] = 'required|numeric|min:0'; // Bag Weight
            $rules['price'] = 'required|numeric|min:0'; // Price per Kg
        }

        $validated = $request->validate($rules);

        return DB::transaction(function () use ($request, $product, $validated) {
            // Lock the product to serialize variant additions
            $lockedProduct = Product::where('id', $product->id)->lockForUpdate()->firstOrFail();

            // Check uniqueness: Product cannot have same variant twice
            if ($lockedProduct->variants()->whereNull('supplier_id')->where('variant_id', $validated['variant_id'])->exists()) {
                return response()->json(['errors' => ['variant_id' => [__('This variant already exists for this product.')]]], 422);
            }

            // Calculation
            $totalPrice = 0;
            if ($lockedProduct->product_type === 'egg') {
                $totalPrice = $validated['price']; // Price is per carton
            } elseif ($lockedProduct->product_type === 'meat') {
                $totalPrice = $validated['price']; // Price is Total
            } elseif ($lockedProduct->product_type === 'organics') {
                $totalPrice = $validated['price']; // Price is Total
            }

            $lockedProduct->variants()->create([
                'variant_id' => $validated['variant_id'],
                'weight' => $validated['weight'] ?? null,
                'units_per_package' => $validated['units_per_package'] ?? null,
                'items_per_unit' => $validated['items_per_unit'] ?? null,
                'price' => $validated['price'],
                'total_price' => $totalPrice,
                'is_active' => $request->boolean('is_active', true),
                'is_available' => $request->boolean('is_available', true),
            ]);

            // Re-fetch used IDs after creation
            $usedVariantIds = $lockedProduct->variants()->whereNull('supplier_id')->pluck('variant_id');

            return response()->json([
                'message' => __('Variant added successfully'),
                'html' => view('product::products.partials.variants-list', [
                    'product' => $lockedProduct,
                    'variants' => $lockedProduct->variants()->whereNull('supplier_id')->with('variant')->latest()->get(),
                    'availableVariants' => Variant::where('type', $lockedProduct->product_type)
                        ->where('is_active', true)
                        ->whereNotIn('id', $usedVariantIds)
                        ->get(),
                ])->render(),
            ]);
        });
    }

    /**
     * Update an existing variant.
     */
    public function update(Request $request, ProductVariant $variant)
    {
        $product = $variant->product;

        // Validation
        $rules = [
            'is_active' => 'nullable|boolean',
            'is_available' => 'nullable|boolean',
        ];

        if ($product->product_type === 'egg') {
            $rules['units_per_package'] = 'required|integer'; // Trays per carton
            $rules['items_per_unit'] = 'required|integer'; // Eggs per tray
            $rules['price'] = 'required|numeric|min:0'; // Price per carton
        } elseif ($product->product_type === 'meat') {
            $rules['weight'] = 'required|numeric|min:0'; // Carton Weight
            $rules['units_per_package'] = 'required|integer'; // Trays/Bags count
            $rules['price'] = 'required|numeric|min:0'; // Price per Kg
        } elseif ($product->product_type === 'organics') {
            $rules['weight'] = 'required|numeric|min:0'; // Bag Weight
            $rules['price'] = 'required|numeric|min:0'; // Price per Kg
        }

        $validated = $request->validate($rules);

        // Calculation
        $totalPrice = 0;
        if ($product->product_type === 'egg') {
            $totalPrice = $validated['price']; // Price is per carton
        } elseif ($product->product_type === 'meat') {
            $totalPrice = $validated['price']; // Price is Total
        } elseif ($product->product_type === 'organics') {
            $totalPrice = $validated['price']; // Price is Total
        }

        $variant->update([
            'weight' => $validated['weight'] ?? null,
            'units_per_package' => $validated['units_per_package'] ?? null,
            'items_per_unit' => $validated['items_per_unit'] ?? null,
            'price' => $validated['price'],
            'total_price' => $totalPrice,
            // Only update these if present? No, the row update likely sends everything or nothing.
            // But usually toggles are separate. Let's assume this is just for data update.
        ]);

        return response()->json([
            'message' => __('Variant updated successfully'),
            // We don't necessarily need to return HTML if we just update the row values via JS,
            // but refreshing the list is easier to ensure calculations (like total price display) are correct.
            'html' => view('product::products.partials.variants-list', [
                'product' => $product,
                'variants' => $product->variants()->whereNull('supplier_id')->with('variant')->latest()->get(),
                'availableVariants' => Variant::where('type', $product->product_type)
                    ->where('is_active', true)
                    ->whereNotIn('id', $product->variants()->whereNull('supplier_id')->pluck('variant_id'))
                    ->get(),
            ])->render(),
        ]);
    }

    /**
     * Delete a variant.
     */
    public function destroy(ProductVariant $variant)
    {
        $product = $variant->product;
        $variant->delete();

        // Re-fetch used IDs after deletion
        $usedVariantIds = $product->variants()->whereNull('supplier_id')->pluck('variant_id');

        return response()->json([
            'message' => __('Variant deleted successfully'),
            'html' => view('product::products.partials.variants-list', [
                'product' => $product,
                'variants' => $product->variants()->whereNull('supplier_id')->with('variant')->latest()->get(),
                'availableVariants' => Variant::where('type', $product->product_type)
                    ->where('is_active', true)
                    ->whereNotIn('id', $usedVariantIds)
                    ->get(),
            ])->render(),
        ]);
    }

    /**
     * Toggle status.
     */
    public function toggleStatus(ProductVariant $variant)
    {
        $variant->update(['is_active' => ! $variant->is_active]);

        return response()->json(['message' => __('Status updated')]);
    }
}
