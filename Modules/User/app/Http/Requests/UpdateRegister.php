<?php

namespace Modules\User\App\Http\Requests;

use App\Http\Requests\BasicRequest;
use Illuminate\Validation\Rule;

class UpdateRegister extends BasicRequest
{
    public function rules(): array
    {
        return [
            'phone' => ['required', 'string', Rule::exists('users', 'phone'),],
            'otp' => ['required', 'string', Rule::exists('otps', 'otp')],
        ];
    }
}

