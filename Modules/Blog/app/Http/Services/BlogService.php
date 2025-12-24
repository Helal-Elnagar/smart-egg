<?php

namespace Modules\Blog\App\Http\Services;

use Modules\Blog\Models\Blog;

class BlogService
{
    public function getAll()
    {
        return Blog::query()
            ->where('is_active', true)
            ->withCount('comments') 
            ->with(['likes'])       
            ->latest()
            ->paginate(10);
    }

    public function findById(int $id)
    {
        return Blog::query()
            ->where('is_active', true)
            ->withCount('comments') 
            ->with([
                'comments',           
                'comments.commentable',
                'likes',              
            ])
            ->find($id);
    }
}
