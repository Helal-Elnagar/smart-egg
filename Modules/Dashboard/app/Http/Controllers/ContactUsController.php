<?php

namespace Modules\Dashboard\App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Modules\Setting\Models\ContactUs;

class ContactUsController extends Controller
{
    use HasDataTable;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            ContactUs::class,
            'dashboard::contactus.partials.table',
            'items',
            ['user', 'city']
        );
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $item = ContactUs::with(['user', 'city'])->findOrFail($id);

        return view('dashboard::contactus.show', compact('item'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        return $this->handleDelete($id, ContactUs::class);
    }

    /**
     * Bulk delete resources.
     */
    public function bulkDestroy(Request $request)
    {
        return $this->handleBulkDelete($request, ContactUs::class);
    }
}
