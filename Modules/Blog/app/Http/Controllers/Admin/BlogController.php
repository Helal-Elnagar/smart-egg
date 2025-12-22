<?php

namespace Modules\Blog\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Modules\Blog\App\Http\Requests\Blog\BlogStoreRequest;
use Modules\Blog\App\Http\Requests\Blog\BlogUpdateRequest;
use Modules\Blog\Models\Blog;

class BlogController extends Controller
{
    use HasDataTable;

    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Blog::class,
            'blog::blogs.partials.table',
            'blogs',
            ['author']
        );
    }

    public function create()
    {
        return view('blog::blogs.create');
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);

        return view('blog::blogs.edit', compact('blog'));
    }

    public function store(BlogStoreRequest $request)
    {
        $data = $request->validated();
        if (isset($data['image'])) {
            unset($data['image']);
        }
        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : true;
        $data['author_id'] = auth('dashboard')->id();
        $blog = Blog::create($data);

        if ($request->hasFile('image')) {
            $blog->addMediaFromRequest('image')->toMediaCollection('blogs');
        }

        noty()->success(__('Created Successfully'));

        return to_route('dashboard.blogs.index');
    }

    public function update(BlogUpdateRequest $request, $id)
    {
        $blog = Blog::findOrFail($id);
        $data = $request->validated();
        if (isset($data['image'])) {
            unset($data['image']);
        }
        if (isset($data['is_active'])) {
            $data['is_active'] = (bool) $data['is_active'];
        }
        $blog->update($data);

        if ($request->hasFile('image')) {
            $blog->clearMediaCollection('blogs');
            $blog->addMediaFromRequest('image')->toMediaCollection('blogs');
        }

        noty()->success(__('Updated Successfully'));

        return to_route('dashboard.blogs.index');
    }

    public function destroy($id)
    {
        return $this->handleDelete($id, Blog::class);
    }

    public function bulkDestroy(Request $request)
    {
        return $this->handleBulkDelete($request, Blog::class);
    }
}
