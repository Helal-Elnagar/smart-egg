<?php

namespace Modules\User\App\Http\Requests;

use App\Http\Requests\BasicRequest;

class ResetOtp extends BasicRequest
{
    public function rules(): array
    {
        return [
            'phone' => 'required|string|exists:users,phone',
            'password' => 'required|string|min:8|confirmed',
            'otp' => ['required', 'digits:5'],
        ];
    }

    public function messages(): array
    {
        return [
            'otp.digits' => 'كود التفعيل غير صالح، يجب أن يكون مكونًا من 5 أرقام',
        ];
    }
}
