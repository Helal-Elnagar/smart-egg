<?php

namespace Modules\Blog\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Responder;
use Modules\Blog\App\Http\Resources\BlogResource;
use Modules\Blog\App\Http\Services\BlogService;

class BlogController extends Controller
{
    public function __construct(
        protected BlogService $blogService
    ) {}

    public function index()
    {
        $blogs = $this->blogService->getAll();

        return Responder::success(
            BlogResource::collection($blogs)
        );
    }

    public function show($id)
    {
        $blog = $this->blogService->findById($id);

        if (! $blog) {
            return Responder::error(__('apis.blog_not_found'), [], 404);
        }

        return Responder::success(
            new BlogResource($blog)
        );
    }
}
