<?php

namespace Modules\User\App\Http\Requests\Address;

use App\Http\Requests\BasicRequest;

class StoreRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'region_id' => 'required|exists:regions,id',
            'city_id' => 'required|int|exists:cities,id',
            'district_id' => 'required|int|exists:districts,id',
            'latitude' => 'required',
            'longitude' => 'required',
            'is_default' => 'sometimes|bool',
        ];
    }
}
