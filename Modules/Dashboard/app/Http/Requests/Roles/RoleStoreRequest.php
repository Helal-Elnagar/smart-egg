<?php

namespace Modules\Dashboard\App\Http\Requests\Roles;

use App\Http\Requests\BasicAdminRequest;
use Illuminate\Foundation\Http\FormRequest;

class RoleStoreRequest extends BasicAdminRequest
{

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ];
    }
}

