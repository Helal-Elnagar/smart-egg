<?php

namespace Modules\Dashboard\App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Dashboard\Models\PaymentMethod;

use function Flasher\Noty\Prime\noty;

class PaymentMethodController extends Controller
{
    use HasDataTable;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse|View
    {
        return $this->handleDataTableRequest(
            $request,
            PaymentMethod::class,
            'dashboard::payment_methods.partials.table',
            'items'
        );
    }

    /**
     * Show the form for editing the specified resource.
     * Allows editing the image and is_active status.
     * Name cannot be updated.
     */
    public function edit($id)
    {
        $item = PaymentMethod::findOrFail($id);

        return view('dashboard::payment_methods.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     * Allows updating the image and is_active status.
     * Name cannot be updated.
     */
    public function update(Request $request, $id)
    {
        $item = PaymentMethod::findOrFail($id);

        $updated = false;

        // Update image if provided
        if ($request->hasFile('image')) {
            $item->clearMediaCollection('image');
            $item->addMediaFromRequest('image')->toMediaCollection('image');
            $updated = true;
        }

        // Update is_active if provided
        if ($request->has('is_active')) {
            $item->is_active = $request->boolean('is_active');
            $updated = true;
        }

        if ($updated) {
            $item->save();
        }

        $message = __('Updated Successfully');
        if ($request->hasFile('image') && $request->has('is_active')) {
            $message = __('Image and Status Updated Successfully');
        } elseif ($request->hasFile('image')) {
            $message = __('Image Updated Successfully');
        } elseif ($request->has('is_active')) {
            $message = __('Status Updated Successfully');
        }

        noty()->success($message);

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => $message,
                'redirect' => route('dashboard.payment_methods.index'),
            ]);
        }

        return redirect()->route('dashboard.payment_methods.index');
    }
}
