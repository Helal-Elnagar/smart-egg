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
            'otp' => ['required', 'digits:5'],
        ];
    }

    public function messages(): array
    {
        return [
            'otp.digits' => 'يجب أن يحتوي كود التفعيل علي 5 أرقام.',
        ];
    }
}
