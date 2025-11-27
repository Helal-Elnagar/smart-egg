<?php

namespace Modules\Category\Services;

use Illuminate\Database\Eloquent\Collection;
use Modules\Category\Models\Category;
use Modules\Category\Repositories\CategoryRepository;

class CategoryService
{
    /**
     * Create a new CategoryService instance.
     */
    public function __construct(protected CategoryRepository $repository) {}

    /**
     * Get all active categories
     */
    public function getAllCategories(): Collection
    {
        return $this->repository->getAllActive();
    }

    /**
     * Get a category with its products
     */
    public function getCategoryWithProducts(int $id): ?Category
    {
        return $this->repository->findWithProducts($id);
    }
}
