<?php

namespace Modules\Category\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Responder;
use Modules\Category\App\Http\Resources\CategoryResource;
use Modules\Category\App\Http\Resources\CategoryWithProductsResource;
use Modules\Category\Services\CategoryService;

class CategoryController extends Controller
{
    public function __construct(protected CategoryService $categoryService) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = $this->categoryService->getAllCategories();

        return Responder::success(
            CategoryResource::collection($categories)
        );
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $category = $this->categoryService->getCategoryWithProducts($id);

        if (! $category) {
            return Responder::error(__('apis.category_not_found'), [], 404);
        }

        return Responder::success(
            CategoryWithProductsResource::collection($category->children)
        );
    }
    /**
     * Show the form for creating a new resource.
     */
}
