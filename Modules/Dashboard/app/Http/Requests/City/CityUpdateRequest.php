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
            'name' => 'sometimes|string|max:255',
            'country_id' => 'sometimes|integer|exists:countries,id',
            'region_id' => 'sometimes|integer|exists:regions,id',
        ];
    }
}
