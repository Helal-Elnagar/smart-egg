<?php

namespace Modules\User\App\Http\Requests\Address;

use App\Http\Requests\BasicRequest;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'region_id' => 'sometimes|exists:regions,id',
            'city_id' => 'sometimes|exists:cities,id',
            'district_id' => 'sometimes|exists:districts,id',
            'latitude' => 'sometimes',
            'longitude' => 'sometimes',
            'is_default' => 'sometimes|bool'
        ];
    }
}

