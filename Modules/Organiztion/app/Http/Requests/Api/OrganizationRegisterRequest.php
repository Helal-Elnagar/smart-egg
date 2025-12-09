<?php

namespace Modules\Organiztion\App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class OrganizationRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'account_type' => ['required', 'in:government,institution,factory,company,hospital'],
            'full_name' => ['required', 'string', 'max:255'],
            'mobile_number' => ['required', 'string', 'max:30', 'unique:organizations,mobile_number', 'regex:/^0?5[0-9]{8}$/'],
            'email' => ['required', 'email', 'unique:organizations,email'],
            'password' => ['required', 'confirmed', 'string', 'min:8'],
            'establishment_name' => ['required', 'string', 'max:255'],
            'establishment_logo' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10221'],
            'commercial_registration_number' => ['required', 'string', 'max:255'],
            'commercial_registration_image' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10221'],
            'registration_issue_date' => ['required', 'date'],
            'registration_expiry_date' => ['required', 'date', 'after:registration_issue_date'],
            'tax_number' => ['required', 'string', 'max:255'],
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
}
