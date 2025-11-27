<?php

namespace Modules\Dashboard\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Modules\Dashboard\Enums\ReasonType;
use Modules\Dashboard\Http\Requests\Reason\StoreRequest;
use Modules\Dashboard\Http\Requests\Reason\UpdateRequest;
use Modules\Dashboard\Models\Reason;

class ReasonController extends Controller
{
    use HasDataTable;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Reason::class,
            'dashboard::reasons.partials.table',
            'items',
            [] // Eager load relationships if needed
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $types = ReasonType::cases();

        return view('dashboard::reasons.create', compact('types'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $data = $request->validated();

        Reason::create($data);

        noty()->success(__('Reason Created Successfully'));

        return to_route('dashboard.reasons.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $item = Reason::findOrFail($id);
        $types = ReasonType::cases();

        return view('dashboard::reasons.edit', compact('item', 'types'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, $id)
    {
        $item = Reason::findOrFail($id);
        $data = $request->validated();

        $item->update($data);

        noty()->success(__('Reason Updated Successfully'));

        return to_route('dashboard.reasons.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reason $reason)
    {
        return $this->handleDelete($reason->id, Reason::class);
    }

    /**
     * Bulk destroy reasons
     */
    public function bulkDestroy(Request $request)
    {
        return $this->handleBulkDelete($request, Reason::class);
    }
}
