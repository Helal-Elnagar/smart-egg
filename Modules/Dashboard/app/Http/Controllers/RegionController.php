<?php

namespace Modules\Dashboard\App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Modules\Dashboard\App\Http\Requests\Region\RegionStoreRequest;
use Modules\Dashboard\App\Http\Requests\Region\RegionUpdateRequest;
use Modules\Setting\Models\Country;
use Modules\Setting\Models\Region;

class RegionController extends Controller
{
    use HasDataTable;

    /**
     * Index page with AJAX table rendering
     */
    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Region::class,
            'dashboard::regions.partials.table',
            'items'
        );
    }

    public function create()
    {

        $countries = Country::all();

        return view('dashboard::regions.create', compact('countries'));
    }

    public function edit($id)
    {
        $item = Region::findOrFail($id);
        $countries = Country::all();

        return view('dashboard::regions.edit', compact('item', 'countries'));
    }

    public function store(RegionStoreRequest $request)
    {
        Region::create($request->validated());
        noty()->success(__('Region Created Successfully'));

        return to_route('dashboard.regions.index');
    }

    public function update(RegionUpdateRequest $request, $id)
    {
        $item = Region::findOrFail($id);
        $item->update($request->validated());
        noty()->success(__('Region Updated Successfully'));

        return to_route('dashboard.regions.index');
    }

    public function destroy($id)
    {
        return $this->handleDelete($id, Region::class);
    }

    public function bulkDestroy(Request $request)
    {
        return $this->handleBulkDelete($request, Region::class);
    }
}
