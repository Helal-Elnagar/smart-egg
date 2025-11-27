<?php

namespace Modules\Dashboard\App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Modules\Dashboard\App\Http\Requests\Country\CountryStoreRequest;
use Modules\Dashboard\App\Http\Requests\Country\CountryUpdateRequest;
use Modules\Setting\Models\Country;

class CountryController extends Controller
{
    use HasDataTable;

    /**
     * Index page with AJAX table rendering
     */
    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Country::class,
            'dashboard::countries.partials.table',
            'items'
        );
    }

    public function create()
    {
        return view('dashboard::countries.create');
    }

    public function edit($id)
    {
        $item = Country::findOrFail($id);

        return view('dashboard::countries.edit', compact('item'));
    }

    public function store(CountryStoreRequest $request)
    {
        Country::create($request->validated());
        noty()->success(__('Created Successfully'));

        return to_route('dashboard.countries.index');
    }

    public function update(CountryUpdateRequest $request, $id)
    {
        $item = Country::findOrFail($id);
        $item->update($request->validated());
        noty()->success(__('Updated Successfully'));

        return to_route('dashboard.countries.index');
    }

    public function destroy($id)
    {
        return $this->handleDelete($id, Country::class);
    }

    public function bulkDestroy(Request $request)
    {
        return $this->handleBulkDelete($request, Country::class);
    }
}


