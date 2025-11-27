<?php

namespace Modules\Content\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Modules\Content\App\Http\Requests\Page\StoreRequest;
use Modules\Content\App\Http\Requests\Page\UpdateRequest;
use Modules\Content\Models\Page;

class PageController extends Controller
{
    use HasDataTable;

    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Page::class,
            'content::pages.partials.table',
            'items',
            []
        );
    }

    public function create()
    {
        return view('content::pages.create');
    }

    public function store(StoreRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active');

        // Generate slug from Arabic title
        $default_lang = config('app.locale', 'ar');
        $title = $data['title'][$default_lang] ?? $data['title']['en'] ?? '';
        $data['slug'] = \Str::slug($title);

        Page::create($data);

        noty()->success(__('Page Created Successfully'));

        return to_route('dashboard.pages.index');
    }

    public function edit($id)
    {
        $item = Page::findOrFail($id);

        return view('content::pages.edit', compact('item'));
    }

    public function update(UpdateRequest $request, $id)
    {
        $item = Page::findOrFail($id);
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active');

        // Generate slug from Arabic title
        $default_lang = config('app.locale', 'ar');
        $title = $data['title'][$default_lang] ?? $data['title']['en'] ?? '';
        $data['slug'] = \Str::slug($title);

        $item->update($data);

        noty()->success(__('Page Updated Successfully'));

        return to_route('dashboard.pages.index');
    }

    public function destroy(Page $page)
    {
        return $this->handleDelete($page->id, Page::class);
    }

    public function bulkDestroy(Request $request)
    {
        return $this->handleBulkDelete($request, Page::class);
    }
}
