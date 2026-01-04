<?php

namespace Modules\Dashboard\App\Http\Requests\Region;

use App\Http\Requests\BasicAdminRequest;

class RegionUpdateRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'country_id' => 'required|exists:countries,id',

        ];
    }

    public function messages(): array
    {
        return [
            'country_id.required' => __('The country field is required.'),
            'country_id.exists' => __('The selected country is invalid.'),
            'name.required' => __('The name field is required.'),
            'name.string' => __('The name must be a string.'),
        ];
    }
}
