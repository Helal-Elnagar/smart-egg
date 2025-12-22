<?php

namespace Modules\Dashboard\App\Http\Requests\Region;

use App\Http\Requests\BasicAdminRequest;

class RegionUpdateRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'name' => 'nullable|string',
            'country_id' => 'required|exists:countries,id',

        ];
    }
}
