<?php

namespace Modules\Supplier\App\Http\Requests\Auth;

use App\Http\Requests\BasicAdminRequest;

class RegisterStepOneRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required', 'string', 'email', 'max:255',
                'unique:suppliers,email',
            ],

            'phone' => [
                'required', 'string',
                'regex:/^0?5[0-9]{8}$/',
                'unique:suppliers,phone',
            ],

            'password' => ['required', 'string', 'min:6'],

            'account_type' => ['required', 'string', 'in:farm,factory,supplier'],

            'product_types' => ['nullable', 'array'],
            'product_types.*' => ['string', 'in:poultry_meat,eggs,organic'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة',
            'email.unique' => 'البريد الإلكتروني مستخدم بالفعل',
            'phone.regex' => 'رقم الجوال يجب أن يبدأ بـ 5 ويمكن أن يحتوي على 0 في البداية',
            'phone.unique' => 'رقم الجوال مستخدم بالفعل',
            'password.min' => 'كلمه المرور يجب ان تكون 6 أرقام أو حروف علي الأقل',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'الاسم',
            'email' => 'البريد الإلكتروني',
            'phone' => 'الهاتف',
            'password' => 'كلمة المرور',
            'account_type' => 'نوع الحساب',
            'product_types' => 'أنواع المنتجات',
        ];
    }
}
