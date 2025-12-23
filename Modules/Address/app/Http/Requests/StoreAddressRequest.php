<?php

namespace Modules\Address\App\Http\Requests;

use App\Http\Requests\BasicRequest;

class StoreAddressRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'receiver_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^5[0-9]{8}$/'],
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lang' => ['required', 'numeric'],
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
