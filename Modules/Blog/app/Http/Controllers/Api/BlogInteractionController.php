<?php

namespace Modules\Blog\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Responder;
use Illuminate\Http\JsonResponse;
use Modules\Blog\App\Http\Requests\Api\StoreCommentRequest;
use Modules\Blog\App\Http\Requests\Api\StoreLikeRequest;
use Modules\Blog\Models\Blog;
use Modules\Blog\Models\Comment;
use Modules\Blog\Models\Like;

class BlogInteractionController extends Controller
{
    /**
     * POST /api/v1/blogs/{id}/like
     * Create a new like for a blog.
     */
    public function storeLike(StoreLikeRequest $request, int $id): JsonResponse
    {
        $blog = Blog::query()->where('is_active', 1)->find($id);
        if (! $blog) {
            return Responder::error(__('apis.blog_not_found'), [], 404);
        }

        $payload = $request->validated();
        $like = Like::create([
            'type' => $payload['type'] ?? 'like',
            'likeable_id' => $blog->id,
            'likeable_type' => Blog::class,
        ]);

        return Responder::success( __('Created Successfully'), 200);
    }

    /**
     * POST /api/v1/blogs/{id}/comments
     * Create a new comment for a blog.
     */
    public function storeComment(StoreCommentRequest $request, int $id): JsonResponse
    {
        $blog = Blog::query()->where('is_active', 1)->find($id);
        if (! $blog) {
            return Responder::error(__('apis.blog_not_found'), [], 404);
        }

        $payload = $request->validated();
        $comment = Comment::create([
            'comment' => $payload['comment'],
            'commentable_id' => $blog->id,
            'commentable_type' => Blog::class,
        ]);

        return Responder::success( __('Created Successfully'), 200);
    }
}
