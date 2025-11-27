<?php

namespace Modules\Landing\App\Http\Requests\ClientReviews;

use App\Http\Requests\BasicAdminRequest;

class StoreRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:1000'],
            'image' => ['required', 'image', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
