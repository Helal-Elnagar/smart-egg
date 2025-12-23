<?php

namespace Modules\Address\App\Http\Requests;

use App\Http\Requests\BasicRequest;

class UpdateAddressRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'receiver_name' => ['sometimes', 'string', 'max:255'],
            'phone' => ['sometimes', 'string', 'regex:/^5[0-9]{8}$/'],
            'lat' => ['sometimes', 'numeric', 'between:-90,90'],
            'lang' => ['sometimes', 'numeric'],
            'description' => ['nullable', 'string'],
            'is_default' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'receiver_name.required' => 'حقل اسم المستخدم مطلوب',
            'lat.required' => 'يجب تحديد موقعك على الخريطة للمتابعة',
            'lang.required' => 'يجب تحديد موقعك على الخريطة للمتابعة',
            'phone.regex' => 'رقم الهاتف السعودي غير صحيح، يرجى إدخال رقم يبدأ بـ 5 ويتكون من 9 أرقام',
        ];
    }
}
