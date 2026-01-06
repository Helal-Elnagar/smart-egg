<?php

namespace Modules\User\App\Http\Requests;

use App\Http\Requests\BasicRequest;
use Illuminate\Validation\Rule;

class UpdateRegister extends BasicRequest
{
    public function rules(): array
    {
        return [
            'phone' => ['required', 'string', 'regex:/^0?5\d{8}$/', Rule::exists('users', 'phone')],
            'otp' => ['required', 'string', Rule::exists('otps', 'otp')],
        ];
    }
}
