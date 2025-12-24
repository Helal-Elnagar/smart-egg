<?php

namespace Modules\Stores\App\Http\Requests\Api;

use App\Http\Requests\BasicRequest;

class StoreVerifyOtpRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'mobile_number' => ['required', 'string', 'exists:stores,mobile_number'],
            'otp' => ['required', 'digits_between:4,6'],
        ];
    }

    public function messages(): array
    {
        return [
            'otp.digits_between' =>'يجب أن يحتوي كود التفعيل علي 5 أرقام',
        ];
    }
}
