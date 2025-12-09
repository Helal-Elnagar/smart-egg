<?php

namespace Modules\Supplier\App\Http\Requests\Auth;

use App\Http\Requests\BasicAdminRequest;

class RegisterStepTwoRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'logo' => ['nullable', 'image', 'max:4096'],

            'commercial_registration_number' => ['nullable', 'string', 'regex:/^[0-9]{10}$/'],
            'commercial_issue_date' => ['nullable', 'date'],
            'commercial_expiry_date' => ['nullable', 'date', 'after:commercial_issue_date'],
            'commercial_document' => ['nullable', 'image', 'max:8192'],

            'tax_number' => ['nullable', 'string', 'regex:/^[3][0-9]{14}$/'],
            'tax_certificate_image' => ['nullable', 'image', 'max:8192'],

            'municipality_license_number' => ['nullable', 'string', 'regex:/^[0-9]{8,12}$/'],
            'municipality_issue_date' => ['nullable', 'date'],
            'municipality_expiry_date' => ['nullable', 'date', 'after:municipality_issue_date'],
            'municipality_license_image' => ['nullable', 'image', 'max:8192'],

            'phone_ownership_image' => ['nullable', 'image', 'max:8192'],

            'region_id' => ['required', 'integer', 'exists:regions,id'],
            'city_id' => ['required', 'integer', 'exists:cities,id'],
            'district_id' => ['nullable', 'integer', 'exists:districts,id'],
            'map_location' => ['required', 'string', 'max:1000'],

            'bank_name' => ['required', 'string', 'max:255'],
            'beneficiary_name' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'regex:/^[0-9]{8,20}$/'],
            'iban' => ['required', 'string', 'regex:/^SA[0-9]{22}$/'],

            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'commercial_registration_number.regex' => 'رقم السجل التجاري يجب أن يكون 10 أرقام',
            'tax_number.regex' => 'الرقم الضريبي يجب أن يكون 15 رقماً ويبدأ بالرقم 3',
            'municipality_license_number.regex' => 'رقم رخصة البلدية يجب أن يكون بين 8 و 12 رقماً',
            'account_number.regex' => 'رقم الحساب يجب أن يكون بين 8 و 20 رقماً',
            'iban.regex' => 'رقم الآيبان يجب أن يبدأ بـ SA ويكون مكوناً من 24 حرفاً',
            'commercial_expiry_date.after' => 'تاريخ انتهاء السجل التجاري يجب أن يكون بعد تاريخ الإصدار',
            'municipality_expiry_date.after' => 'تاريخ انتهاء البلدية يجب أن يكون بعد تاريخ الإصدار',
        ];
    }

    public function attributes(): array
    {
        return [
            'logo' => 'الشعار',
            'commercial_registration_number' => 'رقم السجل التجاري',
            'commercial_issue_date' => 'تاريخ الإصدار التجاري',
            'commercial_expiry_date' => 'تاريخ انتهاء السجل التجاري',
            'commercial_document' => 'الوثيقة التجارية',
            'tax_certificate_image' => 'صورة شهادة الضريبة',
            'tax_number' => 'الرقم الضريبي',
            'municipality_license_number' => 'رقم رخصة البلدية',
            'municipality_issue_date' => 'تاريخ إصدار البلدية',
            'municipality_expiry_date' => 'تاريخ انتهاء البلدية',
            'municipality_license_image' => 'صورة رخصة البلدية',
            'phone_ownership_image' => 'صورة ملكية الهاتف',
            'city_id' => 'المدينة',
            'district_id' => 'الحي',
            'region_id' => 'المنطقة',
            'bank_name' => 'اسم البنك',
            'beneficiary_name' => 'اسم المستفيد',
            'account_number' => 'رقم الحساب',
            'iban' => 'رقم الآيبان',
            'map_location' => 'الموقع على الخريطة',
            'is_active' => 'نشط',
        ];
    }
}
