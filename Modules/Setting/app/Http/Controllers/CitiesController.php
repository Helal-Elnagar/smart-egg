<?php

namespace Modules\Setting\App\Http\Controllers;

use App\Facades\Responder;
use App\Http\Controllers\Controller;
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

        public function Cities()
    {
        $cities = City::query()
            ->when(request('region_id'), fn ($q) => $q->where('region_id', request('region_id')))
            ->get();

        return Responder::success([
            'cities' => CityResource::collection($cities),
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
