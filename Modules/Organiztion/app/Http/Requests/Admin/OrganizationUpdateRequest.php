<?php

namespace Modules\Organiztion\App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class OrganizationUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id') ?? $this->route('organization');

        return [
            'account_type' => ['sometimes', 'in:government,institution,factory,company,hospital'],
            'full_name' => ['sometimes', 'string', 'max:255'],
            'mobile_number' => ['sometimes', 'string', 'max:30', 'unique:organizations,mobile_number,'.$id],
            'email' => ['sometimes', 'email', 'unique:organizations,email,'.$id],
            'password' => ['nullable', 'string', 'min:8'],
            'establishment_name' => ['sometimes', 'string', 'max:255'],
            'establishment_logo' => ['sometimes', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'commercial_registration_number' => ['nullable', 'string', 'max:255'],
            'commercial_registration_image' => ['sometimes', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'registration_issue_date' => ['sometimes', 'date'],
            'registration_expiry_date' => ['sometimes', 'date', 'after:registration_issue_date'],
            'tax_number' => ['nullable', 'string', 'max:255'],
            'legal_agent_name' => ['sometimes', 'string', 'max:255'],
            'agency_document_image' => ['sometimes', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'region_id' => ['sometimes', 'integer', 'exists:regions,id'],
            'city_id' => ['sometimes', 'integer', 'exists:cities,id'],
            'account_status' => ['sometimes', 'in:pending,reviewed,approved,rejected'],
            'is_active' => ['sometimes', 'boolean'],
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
            'establishment_name' => 'اسم المنشأة',
            'establishment_logo' => 'شعار المنشأة',
            'commercial_registration_number' => 'رقم السجل التجاري',
            'commercial_registration_image' => 'صورة السجل التجاري',
            'registration_issue_date' => 'تاريخ إصدار السجل',
            'registration_expiry_date' => 'تاريخ انتهاء السجل',
            'tax_number' => 'الرقم الضريبي',
            'legal_agent_name' => 'اسم الوكيل القانوني',
            'agency_document_image' => 'صورة الوكالة القانونية',
            'region' => 'المنطقة',
            'city_id' => 'المدينة',
            'account_status' => 'حالة الحساب',
            'is_active' => 'الحالة',
        ];
    }
}
