<?php

namespace Modules\Category\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Modules\Category\App\Http\Requests\Category\CategoryStoreRequest;
use Modules\Category\App\Http\Requests\Category\CategoryUpdateRequest;
use Modules\Category\Models\Category;

class CategoryController extends Controller
{
    use HasDataTable;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse|View
    {
        return $this->handleDataTableRequest(
            $request,
            Category::class,
            'category::categories.partials.table',
            'items',
            ['parent'] // Eager load parent relationship
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $parents = Category::whereNull('parent_id')->get();

        return view('category::categories.create', compact('parents'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryStoreRequest $request): RedirectResponse
    {
        $data = Arr::except($request->validated(), keys: ['image']);
        $data['is_active'] = isset($data['is_active']);

        Category::create($data);

        noty()->success('تم إنشاء القسم بنجاح');

        return to_route('dashboard.categories.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category): View
    {
        $parents = Category::whereNull('parent_id')->where('id', '!=', $category->id)->get();

        return view('category::categories.edit', ['item' => $category, 'parents' => $parents]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryUpdateRequest $request, Category $category): RedirectResponse
    {
        $data = Arr::except($request->validated(), ['image']);
        $data['is_active'] = isset($data['is_active']);
        $category->update($data);
        noty()->success('تم تحديث بيانات القسم بنجاح');

        return to_route('dashboard.categories.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category): JsonResponse
    {
        return $this->handleDelete($category->id, Category::class);
    }

    /**
     * Bulk delete resources.
     */
    public function bulkDestroy(Request $request): JsonResponse
    {
        return $this->handleBulkDelete($request, Category::class);
    }
}
