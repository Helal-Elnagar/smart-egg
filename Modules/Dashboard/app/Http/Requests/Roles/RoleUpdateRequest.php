<?php

namespace Modules\Dashboard\App\Http\Requests\Roles;

use App\Http\Requests\BasicAdminRequest;
use Illuminate\Validation\Rule;

class RoleUpdateRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('roles')->ignore($this->route('role'))],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ];
    }
}

