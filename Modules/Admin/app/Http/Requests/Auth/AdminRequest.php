<?php

namespace Modules\Admin\App\Http\Requests\Auth;

use App\Http\Requests\BasicAdminRequest;

class AdminRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'email' => 'required|string|exists:admins,email',
            'password' => 'required|string',
            'device_token' => 'nullable|string',
        ];
    }
}
