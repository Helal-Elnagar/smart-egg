<?php

namespace Modules\Dashboard\App\Http\Requests\City;

use Illuminate\Foundation\Http\FormRequest;

class CityStoreRequest extends FormRequest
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
}
