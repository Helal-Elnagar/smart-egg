<?php

namespace Modules\Dashboard\App\Http\Requests\Bank;

use App\Http\Requests\BasicAdminRequest;

class UpdateRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'max:4096'],
        ];
    }
}
