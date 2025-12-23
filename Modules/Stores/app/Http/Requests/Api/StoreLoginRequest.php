<?php

namespace Modules\Stores\App\Http\Requests\Api;

use App\Http\Requests\BasicRequest;

class StoreLoginRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'mobile_number' => ['required', 'string', 'regex:/^5[0-9]{8}$/'],
            'password' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'mobile_number.regex' => 'رقم الهاتف السعودي غير صحيح، يرجى إدخال رقم يبدأ بـ 5 ويتكون من 9 أرقام',
        ];
    }
}
