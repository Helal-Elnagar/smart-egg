<?php

namespace Modules\Product\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Modules\Category\Models\Category;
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
            'items'
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::whereNull('parent_id')->with('children')->get();

        return view('product::products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductStoreRequest $request)
    {
        $data = Arr::except($request->validated(), ['image']);
        $data['is_active'] = isset($data['is_active']);

        Product::create($data);

        noty()->success(__('Product Created Successfully'));

        return to_route('product.products.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $item = Product::findOrFail($id);
        $categories = Category::whereNull('parent_id')->with('children')->get();

        return view('product::products.edit', compact('item', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductUpdateRequest $request, $id)
    {
        $item = Product::findOrFail($id);
        $data = Arr::except($request->validated(), ['image']);
        $data['is_active'] = isset($data['is_active']);
        $data['is_refunded'] = isset($data['is_refunded']);

        $item->update($data);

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
