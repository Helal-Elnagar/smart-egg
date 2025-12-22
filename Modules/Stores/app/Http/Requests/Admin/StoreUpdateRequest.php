<?php

namespace Modules\Stores\App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'full_name' => ['sometimes', 'string', 'min:3', 'max:255'],
            'mobile_number' => ['sometimes', 'string', 'max:30', 'unique:stores,mobile_number,'.$id, 'regex:/^5[0-9]{8}$/'],
            'email' => ['sometimes', 'email', 'regex:/^.+@.+\..+$/', 'unique:stores,email,'.$id],
            'password' => ['sometimes', 'string', 'min:6'],
            'region_id' => ['sometimes', 'integer', 'exists:regions,id'],
            'city_id' => ['sometimes', 'integer', 'exists:cities,id'],
            'account_type' => ['sometimes', 'in:grocery,poultry_shop,supermarket'],
            'commercial_registration_number' => ['sometimes', 'numeric', 'digits:10', 'unique:stores,commercial_registration_number,'.$id],
            'commercial_registration_image' => ['sometimes', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'registration_issue_date' => ['sometimes', 'date'],
            'registration_expiry_date' => ['sometimes', 'date', 'after:registration_issue_date'],
            'tax_number' => ['sometimes', 'numeric', 'digits:15', 'starts_with:3', 'unique:stores,tax_number,'.$id],
            'account_status' => ['sometimes', 'in:pending,reviewed,approved,rejected'],
            'is_active' => ['nullable', 'boolean', 'sometimes'],
        ];
    }

    public function messages(): array
    {
        return [
            'mobile_number.regex' => 'رقم الهاتف السعودي غير صحيح، يرجى إدخال رقم يبدأ بـ 5 ويتكون من 9 أرقام',
            'email.email' => 'يجب إدخال بريد إلكتروني صالح',
            'email.regex' => 'يجب إدخال بريد إلكتروني صالح',
            'full_name.min' => 'يجب ان يكون الاسم من 3 حروف علي الأقل',
            'commercial_registration_number.digits' => 'يجب ان يكون رقم السجل مكون من 10 أرقام',
            'commercial_registration_number.numeric' => 'يجب ان يكون رقم السجل مكون من أرقام فقط',
            'commercial_registration_number.unique' => 'رقم السجل التجاري مستخدم من قبل',
            'tax_number.digits' => 'يجب أن يكون الرقم الضريبي مكون من 15 رقم ويبدأ ب3',
            'tax_number.starts_with' => 'يجب أن يكون الرقم الضريبي مكون من 15 رقم ويبدأ ب3',
            'tax_number.numeric' => 'يجب أن يكون الرقم الضريبي مكون من أرقام فقط',
            'tax_number.unique' => 'الرقم الضريبي مستخدم من قبل',
            'password.min' => 'يجب ان تتكون كلمه المرور من 6 أرقام أو حروف علي الأقل',
        ];
    }

    public function attributes(): array
    {
        return [
            'full_name' => 'الاسم الكامل',
            'mobile_number' => 'رقم الجوال',
            'email' => 'البريد الإلكتروني',
            'password' => 'كلمة المرور',
            'region_id' => 'المنطقة',
            'city_id' => 'المدينة',
            'account_type' => 'نوع الحساب',
            'commercial_registration_number' => 'رقم السجل التجاري',
            'commercial_registration_image' => 'صورة السجل التجاري',
            'registration_issue_date' => 'تاريخ إصدار السجل',
            'registration_expiry_date' => 'تاريخ انتهاء السجل',
            'tax_number' => 'الرقم الضريبي',
            'account_status' => 'حالة الحساب',
        ];
    }
}
