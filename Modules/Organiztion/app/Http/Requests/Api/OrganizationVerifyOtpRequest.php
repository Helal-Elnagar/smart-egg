<?php

namespace Modules\Organiztion\App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class OrganizationVerifyOtpRequest extends FormRequest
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
}
