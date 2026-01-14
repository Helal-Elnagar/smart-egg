<?php

namespace Modules\Setting\App\Http\Controllers;

use App\Facades\Responder;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Setting\Models\City;
use Modules\Setting\Models\District;
use Modules\Setting\Models\Region;
use Modules\Setting\Transformers\CityResource;
use Modules\Setting\Transformers\DistrictResource;
use Modules\Setting\Transformers\RegionResource;

class CitiesController extends Controller
{
    public function Region()
    {
        $regions = RegionResource::collection(Region::latest()->get());

        return Responder::success($regions);
    }

    // public function Cities()
    // {
    //     $cities = City::where('country_id', 2)
    //         ->when(request('region_id'), fn ($q) => $q->where('region_id', request('region_id')))
    //         ->get();

    //     return Responder::success([
    //         'cities' => CityResource::collection($cities),
    //     ]);
    // }

    public function Cities(Request $request)
    {
        $perPage = (int) ($request->get('per_page', 50));
        if ($perPage < 1) {
            $perPage = 50;
        }

        $paginator = City::query()
            ->when($request->get('region_id'), fn ($q) => $q->where('region_id', $request->get('region_id')))
            ->orderBy('name')
            ->paginate($perPage);

        return Responder::success([
            'cities' => CityResource::collection($paginator->items()),
            'has_more' => $paginator->hasMorePages(),
            'next_page' => $paginator->hasMorePages() ? ($paginator->currentPage() + 1) : null,
            'total' => $paginator->total(),
        ]);
    }

    // public function District()
    // {
    //     $district = District::when(request('city_id'), fn ($q) => $q->where('city_id', request('city_id')))
    //         ->get();

    //     return Responder::success([
    //         'district' => DistrictResource::collection($district),
    //     ]);
    // }
    public function District()
    {
        $districts = DistrictResource::collection(District::where('status', 1)->latest()->get());

        return Responder::success($districts);
    }
}
