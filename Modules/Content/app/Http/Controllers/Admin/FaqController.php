<?php

namespace Modules\Content\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Modules\Content\App\Http\Requests\Faq\StoreRequest;
use Modules\Content\App\Http\Requests\Faq\UpdateRequest;
use Modules\Content\Models\Faq;

class FaqController extends Controller
{
    use HasDataTable;

    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Faq::class,
            'content::faqs.partials.table',
            'items',
            []
        );
    }

    public function create()
    {
        return view('content::faqs.create');
    }

    public function store(StoreRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active');

        Faq::create($data);
        noty()->success(__('FAQ Created Successfully'));

        return to_route('dashboard.faqs.index');
    }

    public function edit($id)
    {
        $item = Faq::findOrFail($id);

        return view('content::faqs.edit', compact('item'));
    }

    public function update(UpdateRequest $request, $id)
    {
        $item = Faq::findOrFail($id);
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active');
        $item->update($data);
        noty()->success(__('FAQ Updated Successfully'));

        return to_route('dashboard.faqs.index');
    }

    public function destroy(Faq $faq)
    {
        return $this->handleDelete($faq->id, Faq::class);
    }

    public function bulkDestroy(Request $request)
    {
        return $this->handleBulkDelete($request, Faq::class);
    }
}
