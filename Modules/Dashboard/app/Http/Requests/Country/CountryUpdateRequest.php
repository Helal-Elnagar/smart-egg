<?php

namespace Modules\Dashboard\App\Http\Requests\Country;

use App\Http\Requests\BasicAdminRequest;

class CountryUpdateRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'name' => 'nullable|string|max:255',
            'key' => 'nullable|string|max:255',
            'currency' => 'nullable|string|max:255',
            'currency_code' => 'nullable|string|max:255',
            'iso2' => 'nullable|string|max:255',
            'iso3' => 'nullable|string|max:255',
            'flag' => 'nullable|string|max:255',
        ];
    }
}
