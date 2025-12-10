<?php

namespace Modules\Organiztion\App\Http\Requests\Api;

use App\Http\Requests\BasicRequest;

class OrganizationResetPasswordRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'mobile_number' => ['required', 'string', 'exists:organizations,mobile_number'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'otp' => ['required', 'digits_between:4,6'],
        ];
    }
}
