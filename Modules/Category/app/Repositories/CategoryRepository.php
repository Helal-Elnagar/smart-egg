<?php

namespace Modules\Category\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Modules\Category\Models\Category;

class CategoryRepository
{
    /**
     * Create a new CategoryRepository instance.
     */
    public function __construct(protected Category $model) {}

    /**
     * Get all active root categories
     */
    public function getAllActive(): Collection
    {
        return $this->model
            ->whereNull('parent_id')
            ->where('is_active', 1)
            ->get();
    }

    /**
     * Get a category by ID
     */
    public function find(int $id): ?Category
    {
        return $this->model->find($id);
    }

    /**
     * Get category with child categories and their products
     */
    public function findWithProducts(int $id): ?Category
    {
        return $this->model
            ->where('id', $id)
            ->where('is_active', 1)
            ->with([
                'children' => function ($query) {
                    $query->where('is_active', 1)
                        ->with([
                            'products' => function ($q) {
                                $q->where('is_active', 1)->latest();
                            },
                            'parent:id,name',
                        ]);
                },
            ])
            ->first();
    }
}
