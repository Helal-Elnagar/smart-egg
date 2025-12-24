<?php

namespace Modules\Organiztion\App\Http\Requests\Api;

use App\Http\Requests\BasicRequest;

class OrganizationVerifyOtpRequest extends BasicRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mobile_number' => ['required', 'string', 'exists:organizations,mobile_number'],
            'otp' => ['required', 'digits_between:4,6'],
        ];
    }

    public function messages(): array
    {
        return [
            'otp.digits_between' => 'يجب أن يكون حقل OTP بين 4 و6 أرقام.',
        ];
    }
}
