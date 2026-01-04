<?php

namespace Modules\Dashboard\App\Http\Requests\Country;

use App\Http\Requests\BasicAdminRequest;

class CountryUpdateRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'key' => 'required|string|max:255',
            'currency' => 'nullable|string|max:255',
            'currency_code' => 'nullable|string|max:255',
            'iso2' => 'nullable|string|max:255',
            'iso3' => 'nullable|string|max:255',
            'flag' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('The name field is required.'),
            'name.string' => __('The name must be a string.'),
            'name.max' => __('The name must not be greater than 255 characters.'),
            'key.required' => __('The key field is required.'),
            'key.string' => __('The key must be a string.'),
            'key.max' => __('The key must not be greater than 255 characters.'),
            'currency.string' => __('The currency must be a string.'),
            'currency.max' => __('The currency must not be greater than 255 characters.'),
            'currency_code.string' => __('The currency code must be a string.'),
            'currency_code.max' => __('The currency code must not be greater than 255 characters.'),
            'iso2.string' => __('The iso2 must be a string.'),
            'iso2.max' => __('The iso2 must not be greater than 255 characters.'),
            'iso3.string' => __('The iso3 must be a string.'),
            'iso3.max' => __('The iso3 must not be greater than 255 characters.'),
            'flag.string' => __('The flag must be a string.'),
            'flag.max' => __('The flag must not be greater than 255 characters.'),
        ];
    }
}
