<?php

namespace Modules\Organiztion\App\Http\Requests\Api;

use App\Http\Requests\BasicRequest;

class OrganizationLoginRequest extends BasicRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mobile_number' => ['required', 'string', 'exists:organizations,mobile_number'],
            'password' => ['required', 'string'],
        ];
    }
}
