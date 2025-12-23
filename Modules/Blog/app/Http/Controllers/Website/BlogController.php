<?php

namespace Modules\Blog\App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Blog\Models\Blog;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::where('is_active', true)
            ->latest()
            ->paginate(9);

        return view('blog::website.index', compact('blogs'));
    }

    public function show($id)
    {
        $blog = Blog::where('is_active', true)->findOrFail($id);

        return view('blog::website.show', compact('blog'));
    }
}
