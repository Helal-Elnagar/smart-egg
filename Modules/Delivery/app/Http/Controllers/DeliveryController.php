<?php

namespace Modules\Delivery\App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Modules\Delivery\App\Http\Requests\Delivery\StoreRequest;
use Modules\Delivery\App\Http\Requests\Delivery\UpdateRequest;

class DeliveryController extends Controller
{
    use HasDataTable;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            User::class,
            'delivery::deliveries.partials.table',
            'items',
            [],
            function ($query) {
                return $query->delivery(); // Apply delivery scope
            }
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('delivery::deliveries.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $data = $request->validated();
        $data['type'] = 'delivery';
        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : true;
        User::create($data);
        noty()->success(__('Delivery Created Successfully'));

        return to_route('delivery.deliveries.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $delivery = User::delivery()->findOrFail($id);

        return view('delivery::deliveries.edit', compact('delivery'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, $id)
    {
        $delivery = User::delivery()->findOrFail($id);
        $data = $request->validated();
        $data['type'] = 'delivery'; // Ensure type remains delivery
        if (empty($data['password'])) {
            unset($data['password']);
        }
        if (isset($data['is_active'])) {
            $data['is_active'] = (bool) $data['is_active'];
        }
        $delivery->update($data);
        noty()->success(__('Delivery Updated Successfully'));

        return to_route('delivery.deliveries.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        return $this->handleDelete($id, User::class, function ($query) {
            return $query->delivery();
        });
    }

    /**
     * Bulk delete deliveries (AJAX)
     */
    public function bulkDestroy(Request $request)
    {
        return $this->handleBulkDelete($request, User::class, function ($query) {
            return $query->delivery();
        });
    }
}
