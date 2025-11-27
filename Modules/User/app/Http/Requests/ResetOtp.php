<?php

namespace Modules\User\App\Http\Requests;

use App\Http\Requests\BasicRequest;
use Illuminate\Foundation\Http\FormRequest;

class ResetOtp extends BasicRequest
{
    public function rules(): array
    {
        return [
            'phone' => 'required|string|exists:users,phone',
            'password' => 'required|string|min:8|confirmed',
            'otp' => 'required|string|exists:otps,otp'
        ];
    }
}


