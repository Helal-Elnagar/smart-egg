<?php

namespace Modules\Admin\App\Http\Requests\Admin;

use App\Http\Requests\BasicAdminRequest;
use Illuminate\Validation\Rule;

class UpdateAdmin extends BasicAdminRequest
{
    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('admins')->ignore($this->route('admin'))],
            'phone' => ['required', 'string', 'max:20', Rule::unique('admins')->ignore($this->route('admin'))],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_active' => ['required', 'boolean'],
            'role' => ['required', 'string', 'exists:roles,name'],
        ];
    }
}
