<?php

namespace Modules\Organiztion\App\Http\Requests\Api;

use App\Http\Requests\BasicRequest;

class OrganizationSendResetPasswordRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'mobile_number' => [
                'required',
                'string',
                'regex:/^5[0-9]{8}$/',
                'exists:organizations,mobile_number',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'mobile_number.regex' => 'رقم الهاتف السعودي غير صحيح، يرجى إدخال رقم يبدأ بـ 5 ويتكون من 9 أرقام بعد 5',
            'mobile_number.required' => 'حقل رقم الهاتف مطلوب',
            'mobile_number.exists' => 'البيانات المدخلة غير متطابقة مع البيانات المسجلة لدينا',
        ];
    }
}
