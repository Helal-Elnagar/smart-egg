<?php

namespace Modules\Landing\App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Modules\Landing\App\Http\Requests\ClientReviews\StoreRequest;
use Modules\Landing\App\Http\Requests\ClientReviews\UpdateRequest;
use Modules\Landing\App\Models\ClientReview;

class ClientReviewController extends Controller
{
    use HasDataTable;

    /**
     * Client reviews index page
     */
    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            ClientReview::class,
            'landing::client-reviews.partials.table',
            'reviews',
            [],
            function ($query) {
                return $query->orderByRaw('COALESCE(sort_order, 999999), id DESC');
            }
        );
    }

    /**
     * Show create client review form
     */
    public function create()
    {
        return view('landing::client-reviews.create');
    }

    /**
     * Show edit client review form
     */
    public function edit($id)
    {
        $clientReview = ClientReview::findOrFail($id);

        return view('landing::client-reviews.edit', compact('clientReview'));
    }

    /**
     * Store a new client review
     */
    public function store(StoreRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : true;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = $file->store('reviews', 'public');
            $data['image'] = $path;
        }

        ClientReview::create($data);

        noty()->success(__('Review created successfully'));

        return to_route('dashboard.client-reviews.index');
    }

    /**
     * Update an existing client review
     */
    public function update(UpdateRequest $request, $id)
    {
        $clientReview = ClientReview::findOrFail($id);
        $data = $request->validated();

        if (isset($data['is_active'])) {
            $data['is_active'] = (bool) $data['is_active'];
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = $file->store('reviews', 'public');
            $data['image'] = $path;
        }

        $clientReview->update($data);

        noty()->success(__('Review updated successfully'));

        return to_route('dashboard.client-reviews.index');
    }

    /**
     * Delete single client review (AJAX)
     */
    public function destroy($id)
    {
        return $this->handleDelete($id, ClientReview::class);
    }

    /**
     * Bulk delete client reviews (AJAX)
     */
    public function bulkDestroy(Request $request)
    {
        return $this->handleBulkDelete($request, ClientReview::class);
    }
}
