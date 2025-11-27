<?php

namespace Modules\Delivery\App\Http\Requests\Delivery;

use App\Http\Requests\BasicAdminRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'phone' => ['required', 'string', 'max:20'],
            'country_code' => ['nullable', 'string', 'max:10'],
            'password' => ['required', 'string', 'min:8'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}


