<?php

namespace Modules\Dashboard\App\Http\Requests\Auth;

use App\Http\Requests\BasicAdminRequest;

class AdminResetOtpRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'exists:admins,email'],
            'otp' => ['required', 'string', 'min:6', 'max:6', 'exists:admin_otps,otp'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }
}
