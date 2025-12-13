<?php

namespace Modules\Blog\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Responder;
use Modules\Blog\App\Http\Resources\BlogResource;
use Modules\Blog\App\Http\Resources\BlogWithDetailsResource;
use Modules\Blog\App\Http\Services\BlogService;

class BlogController extends Controller
{
    public function __construct(
        protected BlogService $blogService
    ) {}

    /**
     * GET /api/blogs
     */
    public function index()
    {
        $blogs = $this->blogService->getAll();

        return Responder::success(
            BlogResource::collection($blogs)
        );
    }

    /**
     * GET /api/blogs/{id}
     */
    public function show($id)
    {
        $blog = $this->blogService->findActiveById($id);

        if (! $blog) {
            return Responder::error(__('apis.blog_not_found'), [], 404);
        }

        return Responder::success(
            new BlogWithDetailsResource($blog)
        );
    }
}
