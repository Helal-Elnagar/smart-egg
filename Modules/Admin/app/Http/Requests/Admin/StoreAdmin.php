<?php

namespace Modules\Admin\App\Http\Requests\Admin;

use App\Http\Requests\BasicAdminRequest;

class StoreAdmin extends BasicAdminRequest
{
    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:admins,email'],
            'phone' => ['required', 'string', 'max:20', 'unique:admins,phone'],
            'password' => ['required', 'string', 'min:8'],
            'is_active' => ['nullable', 'boolean'],
            'role' => ['required', 'string', 'exists:roles,name'],
        ];
    }
}
