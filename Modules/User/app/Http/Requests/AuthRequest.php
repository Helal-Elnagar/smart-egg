<?php

namespace Modules\User\App\Http\Requests;

use App\Http\Requests\BasicRequest;
use Illuminate\Validation\Rule;

class AuthRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'phone' => ['required', 'string', Rule::exists('users', 'phone')],
            'password' => ['required', 'string', 'min:8'],
            'device_token' => ['nullable', 'string'],
            'device_platform' => ['nullable', 'string', 'in:ios,android,web'],
        ];
    }
}
