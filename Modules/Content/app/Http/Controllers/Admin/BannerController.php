<?php

namespace Modules\Content\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Content\App\Http\Requests\Banner\StoreRequest;
use Modules\Content\App\Http\Requests\Banner\UpdateRequest;
use Modules\Content\Models\Banner;

class BannerController extends Controller
{
    use HasDataTable;

    public function index(Request $request): JsonResponse|View
    {
        return $this->handleDataTableRequest(
            $request,
            Banner::class,
            'content::banners.partials.table',
            'items'
        );
    }

    public function create()
    {
        return view('content::banners.create');
    }

    public function store(StoreRequest $request)
    {
        $data = $request->except(['_token', 'banner_ar', 'banner_en']);
        $data['is_active'] = $request->has('is_active');

        $banner = Banner::create($data);

        if ($request->hasFile('banner_ar')) {
            $banner->addMediaFromRequest('banner_ar')->toMediaCollection('banner_ar');
        }

        if ($request->hasFile('banner_en')) {
            $banner->addMediaFromRequest('banner_en')->toMediaCollection('banner_en');
        }

        noty()->success(__('Banner Created Successfully'));

        return to_route('dashboard.banners.index');
    }

    public function edit($id)
    {
        $item = Banner::findOrFail($id);

        return view('content::banners.edit', compact('item'));
    }

    public function update(UpdateRequest $request, $id)
    {
        $item = Banner::findOrFail($id);
        $data = $request->except(['_token', '_method', 'banner_ar', 'banner_en']);
        $data['is_active'] = $request->has('is_active');

        $item->update($data);

        if ($request->hasFile('banner_ar')) {
            $item->clearMediaCollection('banner_ar');
            $item->addMediaFromRequest('banner_ar')->toMediaCollection('banner_ar');
        }

        if ($request->hasFile('banner_en')) {
            $item->clearMediaCollection('banner_en');
            $item->addMediaFromRequest('banner_en')->toMediaCollection('banner_en');
        }

        noty()->success(__('Banner Updated Successfully'));

        return to_route('dashboard.banners.index');
    }

    public function destroy(Banner $banner): JsonResponse
    {
        return $this->handleDelete($banner->id, Banner::class);
    }

    public function bulkDestroy(Request $request): JsonResponse
    {
        return $this->handleBulkDelete($request, Banner::class);
    }
}
