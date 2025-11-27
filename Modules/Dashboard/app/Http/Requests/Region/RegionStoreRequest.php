<?php

namespace Modules\Dashboard\App\Http\Requests\Region;

use App\Http\Requests\BasicAdminRequest;

class RegionStoreRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return array (
  'name' => 'nullable|string',
            'country_id'            => 'required|exists:countries,id',
);
    }
}

