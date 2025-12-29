<?php

namespace Modules\Stores\App\Http\Requests\Api;

use App\Http\Requests\BasicRequest;

class StoreVerifyOtpRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'mobile_number' => ['required', 'string', 'exists:stores,mobile_number'],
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
