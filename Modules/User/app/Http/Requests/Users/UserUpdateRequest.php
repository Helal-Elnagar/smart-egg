<?php

namespace Modules\User\App\Http\Requests\Users;

use App\Http\Requests\BasicAdminRequest;
use Illuminate\Validation\Rule;

class UserUpdateRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        $id = request()->route('id');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
