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

    public function messages(): array
    {
        return [
            'name.required' => __('The name field is required.'),
            'name.string' => __('The name must be a string.'),
            'name.max' => __('The name must not be greater than 255 characters.'),
            'name.unique' => __('The name has already been taken.'),
            'permissions.array' => __('The permissions must be an array.'),
            'permissions.*.string' => __('The permissions must be a string.'),
            'permissions.*.exists' => __('The selected permissions is invalid.'),
        ];
    }
}
