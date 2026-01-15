<?php

namespace Modules\Organiztion\App\Http\Requests\Api;

use App\Http\Requests\BasicRequest;

class OrganizationRegisterRequest extends BasicRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'account_type' => ['required', 'in:government,institution,factory,company,hospital'],
            'full_name' => ['required', 'string', 'min:3', 'max:255'],
            'mobile_number' => ['required', 'string', 'max:30', 'unique:organizations,mobile_number', 'regex:/^0?5[0-9]{8}$/'],
            'email' => ['required', 'email:rfc,dns', 'unique:organizations,email'],
            'password' => ['required', 'confirmed', 'string', 'min:6'],
            'establishment_name' => ['required', 'string', 'max:255'],
            'establishment_logo' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10221'],
            'commercial_registration_number' => ['required', 'string', 'digits:10', 'regex:/^[0-9]+$/', 'unique:organizations,commercial_registration_number'],
            'commercial_registration_image' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10221'],
            'registration_issue_date' => ['required', 'date'],
            'registration_expiry_date' => ['required', 'date', 'after:registration_issue_date'],
            'tax_number' => ['required', 'string', 'digits:15', 'regex:/^3[0-9]+$/', 'unique:organizations,tax_number'],
            'legal_agent_name' => ['required', 'string', 'max:255'],
            'agency_document_image' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10221'],
            'region_id' => ['required', 'integer', 'exists:regions,id'],
            'city_id' => ['required', 'integer', 'exists:cities,id'],
        ];
    }

    public function attributes(): array
    {
        return [
            'account_type' => 'نوع الحساب',
            'full_name' => 'الاسم الكامل',
            'mobile_number' => 'رقم الجوال',
            'email' => 'البريد الإلكتروني',
            'password' => 'كلمة المرور',
            'password_confirmation' => 'تأكيد كلمة المرور',
            'establishment_name' => 'اسم المنشأة',
            'establishment_logo' => 'شعار المنشأة',
            'commercial_registration_number' => 'رقم السجل التجاري',
            'commercial_registration_image' => 'صورة السجل التجاري',
            'registration_issue_date' => 'تاريخ إصدار السجل',
            'registration_expiry_date' => 'تاريخ انتهاء السجل',
            'tax_number' => 'الرقم الضريبي',
            'legal_agent_name' => 'اسم الوكيل القانوني',
            'agency_document_image' => 'صورة الوكالة القانونية',
            'region_id' => 'المنطقة',
            'city_id' => 'المدينة',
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
            'commercial_registration_number.regex' => 'أرقام فقط بدون حروف أو رموز',
            'commercial_registration_number.unique' => 'رقم السجل التجاري مستخدم من قبل',
            'tax_number.digits' => 'يجب أن يكون الرقم الضريبي مكون من 15 رقم ويبدأ ب3',
            'tax_number.regex' => 'أرقام فقط بدون حروف أو رموز',
            'tax_number.unique' => 'الرقم الضريبي مستخدم من قبل',
            'password.min' => 'يجب ان تتكون كلمه المرور من 6 أرقام أو حروف علي الأقل',
        ];
    }
}
