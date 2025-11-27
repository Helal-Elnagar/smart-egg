<?php

namespace Modules\Setting\App\Http\Requests\ContactUs;

use App\Http\Requests\BasicRequest;

class StoreRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:12',
            'message' => 'required|string',
            'city_id' => 'required|exists:cities,id',
        ];
    }
}
