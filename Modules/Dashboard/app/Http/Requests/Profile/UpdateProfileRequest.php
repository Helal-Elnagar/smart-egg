<?php

namespace Modules\Dashboard\App\Http\Requests\Profile;

use App\Http\Requests\BasicAdminRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        $adminId = auth('dashboard')->id();

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('admins', 'email')->ignore($adminId)],
            'phone' => ['required', 'string', 'max:20', Rule::unique('admins', 'phone')->ignore($adminId)],
            'country_code' => ['nullable', 'string', 'max:6'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ];
    }
}
