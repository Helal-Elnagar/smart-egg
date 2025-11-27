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
        $region = Region::where('country_id', 2)->get();

        return Responder::success([
            'regions' => RegionResource::collection($region),
        ]);
    }

    public function Cities()
    {
        $cities = City::where('country_id', 2)
            ->when(request('region_id'), fn ($q) => $q->where('region_id', request('region_id')))
            ->get();

        return Responder::success([
            'cities' => CityResource::collection($cities),
        ]);
    }

    public function District()
    {
        $district = District::when(request('city_id'), fn ($q) => $q->where('city_id', request('city_id')))
            ->get();

        return Responder::success([
            'district' => DistrictResource::collection($district),
        ]);
    }
}
