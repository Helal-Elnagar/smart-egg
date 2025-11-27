<?php

namespace Modules\Admin\App\Http\Requests\Auth;

use App\Http\Requests\BasicAdminRequest;

class AdminVerifyOtpRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'exists:admins,email'],
            'otp' => ['required', 'digits:6'],
        ];
    }
}
