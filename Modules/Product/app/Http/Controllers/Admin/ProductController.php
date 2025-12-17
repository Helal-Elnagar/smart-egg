<?php

namespace Modules\Product\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Modules\Product\App\Http\Requests\Product\ProductStoreRequest;
use Modules\Product\App\Http\Requests\Product\ProductUpdateRequest;
use Modules\Product\Models\Product;

class ProductController extends Controller
{
    use HasDataTable;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Product::class,
            'product::products.partials.table',
            'items',
            [],
            function ($query) use ($request) {
                // Searchable trait handles filtering by fields ending in _type or _id
                // So explicit where clause is not needed if Searchable is active
                // But we leave it for clarity or if Searchable behavior changes
                // However, let's remove it to rely on Searchable and avoid double filtering 
                // in case of any weird side effects (though double AND is harmless usually)
                // Actually, let's keep it but ensure we trim the input
                if ($request->filled('product_type')) {
                    $query->where('product_type', trim($request->product_type));
                }
                return $query;
            }
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $types = ['egg', 'meat', 'organics'];
        $selectedType = request('product_type');
        return view('product::products.create', compact('types', 'selectedType'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductStoreRequest $request)
    {
        $data = Arr::except($request->validated(), ['image']);
        // is_active checkbox usually sends '1' or nothing. BasicAdminRequest or Validation handles boolean casting often, 
        // but let's ensure it.
        $data['is_active'] = $request->boolean('is_active');
        
        $product = Product::create($data);

        // Image is handled by HasAutoMedia trait automatically if 'image' is in request

        noty()->success(__('Product Created Successfully'));

        return to_route('product.products.index', ['product_type' => $product->product_type]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $item = Product::findOrFail($id);
        $types = ['egg', 'meat', 'organics'];

        return view('product::products.edit', compact('item', 'types'));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return to_route('product.products.edit', $id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductUpdateRequest $request, $id)
    {
        $item = Product::findOrFail($id);
        $data = Arr::except($request->validated(), ['image']);
        
        // Handle boolean toggle if not present in request (unchecked)
        if ($request->has('is_active')) {
             $data['is_active'] = $request->boolean('is_active');
        } else {
             // If field is missing in update, it might mean unchecked for checkboxes 
             // BUT strictly, if it's 'sometimes' in validation, we only update if present?
             // Usually for checkboxes in update forms, we need to be careful.
             // If the form sends is_active=1 or nothing, we assume nothing means 0 IF the field was expected.
             // However, `BasicAdminRequest` or simple HTML forms: unchecked = missing.
             // Let's assume unchecked = false if we are doing a full update, or check if the key exists in payload.
             // In Laravel, `$request->boolean('is_active')` returns false if missing. 
             // But for 'update', sometimes we want to patch.
             // Given the UI is a form submit, it likely sends everything.
             $data['is_active'] = $request->boolean('is_active');
        }

        $item->update($data);

        noty()->success(__('Product Updated Successfully'));

        return to_route('product.products.index', ['product_type' => $item->product_type]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        return $this->handleDelete($id, Product::class);
    }

    public function bulkDestroy(Request $request)
    {
        return $this->handleBulkDelete($request, Product::class);
    }
}
