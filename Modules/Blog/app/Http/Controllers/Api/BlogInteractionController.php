<?php

namespace Modules\Blog\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Responder;
use Illuminate\Http\JsonResponse;
use Modules\Blog\App\Http\Requests\Api\StoreCommentRequest;
use Modules\Blog\App\Http\Requests\Api\StoreLikeRequest;
use Modules\Blog\App\Http\Resources\CommentResource;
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
        $blog = Blog::find($id);
        if (! $blog) {
            return response()->json(['error' => 'Blog not found'], 404);
        }

        $user = request()->user();

        $like = Like::where('blog_id', $id)
            ->where('likeable_type', get_class($user))
            ->where('likeable_id', $user->getAuthIdentifier())
            ->first();

        if ($like) {
            if ($like->type == $request->input('type')) {
                $like->delete();

                return Responder::success(__('Deleted Successfully'), 200);
            } else {
                $like->update([
                    'type' => $request->input('type'),
                ]);

                return Responder::success(__('Updated Successfully'), 200);
            }
        }

        $like = Like::create([
            'type' => $request->input('type', 'like'),
            'likeable_type' => get_class($user),
            'likeable_id' => (int) $user->getAuthIdentifier(),
            'blog_id' => $id,
        ]);

        $like->load('user');

        return Responder::success(__('Created Successfully'), 200);
    }

    /**
     * POST /api/v1/blogs/{id}/comments
     * Create a new comment for a blog.
     */
    public function storeComment(StoreCommentRequest $request, int $id): JsonResponse
    {

        $blog = Blog::find($id);
        if (! $blog) {
            return response()->json(['error' => 'blog not found'], 404);
        }
        $user = request()->user();

        $comment = Comment::create([
            'comment' => $request->input('comment'),
            'blog_id' => $id,
            'commentable_type' => get_class($user),
            'commentable_id' => (int) $user->getAuthIdentifier(),
        ]);

        $comment->load('user');

        return Responder::success(new CommentResource($comment), __('Created Successfully'));
    }
}
