<?php

namespace Modules\Product\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Modules\Product\App\Http\Requests\Product\ProductStoreRequest;
use Modules\Product\App\Http\Requests\Product\ProductUpdateRequest;
use Modules\Product\Models\Packaging;
use Modules\Product\Models\Product;
use Modules\Product\Models\Unit;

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
            'items'
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $packaging = Packaging::orderBy('id')->get(['id', 'name']);
        $units = Unit::orderBy('id')->get(['id', 'name']);
        $types = ['egg', 'meat', 'organics'];

        return view('product::products.create', compact('packaging', 'units', 'types'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductStoreRequest $request)
    {
        $data = Arr::except($request->validated(), ['image', 'unit_ids', 'packaging_ids']);
        $data['is_active'] = isset($data['is_active']);
        $unitIds = $request->input('unit_ids', []);
        $packagingIds = $request->input('packaging_ids', []);

        $product = Product::create($data);
        if (! empty($unitIds)) {
            $product->units()->sync($unitIds);
        }
        if (! empty($packagingIds)) {
            $product->packaging()->sync($packagingIds);
        }

        noty()->success(__('Product Created Successfully'));

        return to_route('product.products.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $item = Product::findOrFail($id);
        $packaging = Packaging::orderBy('id')->get(['id', 'name']);
        $units = Unit::orderBy('id')->get(['id', 'name']);
        $types = ['egg', 'meat', 'organics'];

        return view('product::products.edit', compact('item', 'packaging', 'units', 'types'));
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
        $data = Arr::except($request->validated(), ['image', 'unit_ids', 'packaging_ids']);
        $data['is_active'] = isset($data['is_active']);
        $unitIds = $request->input('unit_ids', []);
        $packagingIds = $request->input('packaging_ids', []);

        $item->update($data);
        $item->units()->sync($unitIds);
        $item->packaging()->sync($packagingIds);

        noty()->success(__('Product Updated Successfully'));

        return to_route('product.products.index');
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
