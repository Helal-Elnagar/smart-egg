<?php

namespace Modules\Stores\App\Http\Requests\Api;

use App\Http\Requests\BasicRequest;

class StoreResetPasswordRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'mobile_number' => [
                'required',
                'string',
                'regex:/^5\d{8}$/',
                'exists:stores,mobile_number',
            ],

            'password' => [
                'required',
                'string',
                'min:6',
                'confirmed',
            ],

            'otp' => [
                'required',
                'digits:5',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'mobile_number.required' => 'رقم الجوال مطلوب',
            'mobile_number.regex' =>
                'رقم الهاتف السعودي غير صحيح، يرجى إدخال رقم يبدأ بـ 5 ويتكون من 9 أرقام بعد 5',
            'mobile_number.exists' => 'رقم الجوال غير مسجل لدينا',

            'password.required' => 'كلمة المرور مطلوبة',
            'password.min' =>
                'يجب أن تتكون كلمة المرور من 6 أحرف على الأقل',
            'password.confirmed' => 'كلمتا المرور غير متطابقتين',

            'otp.required' => 'كود التفعيل مطلوب',
            'otp.digits' =>
                'يجب أن يحتوي كود التفعيل علي 5 أرقام',
        ];
    }
}
