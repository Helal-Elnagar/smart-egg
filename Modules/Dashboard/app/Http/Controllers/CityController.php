<?php

namespace Modules\Dashboard\App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Modules\Dashboard\App\Http\Requests\City\CityStoreRequest;
use Modules\Dashboard\App\Http\Requests\City\CityUpdateRequest;
use Modules\Setting\Models\City;
use Modules\Setting\Models\Country;
use Modules\Setting\Models\Region;

class CityController extends Controller
{
    use HasDataTable;

    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            City::class,
            'dashboard::cities.partials.table',
            'items',
            ['country', 'region']
        );
    }

    public function create()
    {
        $countries = Country::orderBy('name')->get(['id', 'name']);
        $regions = collect();

        if (old('country_id')) {
            $regions = Region::where('country_id', old('country_id'))->orderBy('name')->get(['id', 'name']);
        }

        return view('dashboard::cities.create', compact('countries', 'regions'));
    }

    public function store(CityStoreRequest $request)
    {
        City::create($request->validated());
        noty()->success(__('Created Successfully'));

        return to_route('dashboard.cities.index');
    }

    public function edit($id)
    {
        $item = City::with(['country', 'region'])->findOrFail($id);
        $countries = Country::orderBy('name')->get(['id', 'name']);
        
        $countryId = old('country_id', $item->country_id);
        $regions = Region::where('country_id', $countryId)->orderBy('name')->get(['id', 'name', 'country_id']);

        return view('dashboard::cities.edit', compact('item', 'countries', 'regions'));
    }

    public function update(CityUpdateRequest $request, $id)
    {
        $item = City::findOrFail($id);
        $item->update($request->validated());
        noty()->success(__('Updated Successfully'));

        return to_route('dashboard.cities.index');
    }

    public function destroy($id)
    {
        return $this->handleDelete($id, City::class);
    }

    public function bulkDestroy(Request $request)
    {
        return $this->handleBulkDelete($request, City::class);
    }

    /**
     * Return regions for a given country (used by dependent dropdowns)
     */
    public function regions(Request $request)
    {
        $countryId = (int) $request->get('country_id');
        if (! $countryId) {
            return response()->json(['regions' => []]);
        }

        $locale = app()->getLocale();
        $regions = Region::where('country_id', $countryId)
            ->orderBy('name')
            ->get()
            ->map(function ($r) use ($locale) {
                return [
                    'id' => $r->id,
                    'name' => $r->getTranslation('name', $locale),
                ];
            });

        return response()->json(['regions' => $regions]);
    }

    public function regionByCity(Request $request)
    {
        $cityId = (int) $request->get('city_id');
        if (! $cityId) {
            return response()->json(['region' => null]);
        }

        $locale = app()->getLocale();
        $city = City::find($cityId);
        if (! $city || ! $city->region_id) {
            return response()->json(['region' => null]);
        }

        $region = Region::find($city->region_id);
        if (! $region) {
            return response()->json(['region' => null]);
        }

        return response()->json([
            'region' => [
                'id' => $region->id,
                'name' => $region->getTranslation('name', $locale),
            ],
        ]);
    }
}
