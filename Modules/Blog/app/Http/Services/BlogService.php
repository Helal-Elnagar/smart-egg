<?php

namespace Modules\Blog\App\Http\Services;

use Illuminate\Support\Facades\Validator;
use Modules\Blog\Models\Blog;

class BlogService
{
    public function getAll()
    {
        return Blog::query()
            ->where('is_active', true)
            ->latest()
            ->paginate(10);
    }

    public function findActiveById(int $id): ?Blog
    {
        return Blog::where('is_active', true)->find($id);
    }

    public function create(array $data): Blog
    {
        $validator = Validator::make($data, [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'author_id' => 'required|exists:admins,id',
            'is_active' => 'boolean',
        ]);

        $validated = $validator->validate();

        return Blog::create($validated);
    }
}
