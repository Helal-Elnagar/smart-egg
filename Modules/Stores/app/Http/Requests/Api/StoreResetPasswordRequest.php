<?php

namespace Modules\Stores\App\Http\Requests\Api;

use App\Http\Requests\BasicRequest;

class StoreResetPasswordRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'mobile_number' => ['required', 'string', 'exists:stores,mobile_number'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'otp' => ['required', 'digits_between:4,6'],
        ];
    }
}
