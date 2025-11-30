<?php

namespace Modules\Admin\App\Http\Requests\Auth;

use App\Http\Requests\BasicAdminRequest;

class AdminPerformResetRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'exists:admins,email'],
            'token' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }
}
