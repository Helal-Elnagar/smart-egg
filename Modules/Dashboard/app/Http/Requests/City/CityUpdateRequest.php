<?php

namespace Modules\Dashboard\App\Http\Requests\City;

use Illuminate\Foundation\Http\FormRequest;

class CityUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'country_id' => 'required|integer|exists:countries,id',
            'region_id' => 'required|integer|exists:regions,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('The name field is required.'),
            'name.string' => __('The name must be a string.'),
            'name.max' => __('The name must not be greater than 255 characters.'),
            'country_id.required' => __('The country field is required.'),
            'country_id.integer' => __('The country must be an integer.'),
            'country_id.exists' => __('The selected country is invalid.'),
            'region_id.required' => __('The region field is required.'),
            'region_id.integer' => __('The region must be an integer.'),
            'region_id.exists' => __('The selected region is invalid.'),
        ];
    }
}
