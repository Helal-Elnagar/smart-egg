<?php

namespace Modules\Coupon\App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Modules\Coupon\App\Http\Requests\Coupon\StoreRequest;
use Modules\Coupon\App\Http\Requests\Coupon\UpdateRequest;
use Modules\Coupon\Models\Coupon;

class CouponController extends Controller
{
    use HasDataTable;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Coupon::class,
            'coupon::coupons.partials.table',
            'items',
            [] // Eager load relationships if needed
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('coupon::coupons.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        Coupon::create($request->validated());
        noty()->success(__('Coupon Created Successfully'));

        return to_route('coupon.coupons.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $item = Coupon::findOrFail($id);

        return view('coupon::coupons.show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $item = Coupon::findOrFail($id);

        return view('coupon::coupons.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, $id)
    {
        $item = Coupon::findOrFail($id);
        $item->update($request->validated());
        noty()->success(__('Coupon Updated Successfully'));

        return to_route('coupon.coupons.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Coupon $coupon)
    {
        return $this->handleDelete($coupon->id, Coupon::class);
    }

    /**
     * Bulk destroy coupons
     */
    public function bulkDestroy(Request $request)
    {
        return $this->handleBulkDelete($request, Coupon::class);
    }
}
