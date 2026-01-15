<?php

namespace Modules\Organiztion\App\Http\Requests\Api;

use App\Http\Requests\BasicRequest;

class OrganizationLoginRequest extends BasicRequest
{
    public function authorize(): bool
    {
        return true;
    }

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
            'mobile_number.regex' => 'رقم الهاتف السعودي غير صحيح، يرجى إدخال رقم يبدأ بـ 5 ويتكون من 9 أرقام بعد 5',
            'mobile_number.required' => 'حقل رقم الهاتف مطلوب',
        ];
    }
}
