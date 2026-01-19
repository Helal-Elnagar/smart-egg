<?php

namespace Modules\Supplier\App\Http\Requests\Suppliers;

use App\Http\Requests\BasicAdminRequest;

class StoreRequest extends BasicAdminRequest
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
                'required',
                'regex:/^0?5[0-9]{8}$/',
                'unique:suppliers,phone',
            ],

            'password' => ['required', 'string', 'min:6'],

            'account_type' => ['required', 'string', 'in:farm,factory,supplier'],

            'product_types' => ['required', 'array'],
            'product_types.*' => ['string', 'in:poultry_meat,eggs,organic'],

            'logo' => ['required', 'image', 'max:4096'],

            // ---------------------------------------------
            // COMMERCIAL REGISTRATION (CR)
            // ---------------------------------------------
            'commercial_registration_number' => [
                'required', 'string',
                'regex:/^[0-9]{10}$/',   // Saudi CR = 10 digits
            ],

            'commercial_issue_date' => ['required', 'date'],
            'commercial_expiry_date' => [
                'required', 'date', 'after:commercial_issue_date',
            ],

            'commercial_document' => ['required', 'image', 'max:8192'],

            // ---------------------------------------------
            // TAX CERTIFICATE
            // ---------------------------------------------
            'tax_number' => [
                'required', 'string',
                'regex:/^[3][0-9]{14}$/',  // Saudi VAT number = starts with 3 + 14 digits (15 total)
            ],

            'tax_certificate_image' => ['required', 'image', 'max:8192'],

            // ---------------------------------------------
            // MUNICIPALITY LICENSE
            // ---------------------------------------------
            'municipality_license_number' => [
                'required', 'string',
                'regex:/^[0-9]{8,12}$/',  // typical Baladiya license numbers
            ],

            'municipality_issue_date' => ['required', 'date'],
            'municipality_expiry_date' => [
                'required', 'date', 'after:municipality_issue_date',
            ],

            'municipality_license_image' => ['required', 'image', 'max:8192'],

            // ---------------------------------------------
            // PHONE OWNERSHIP PROOF
            // ---------------------------------------------
            'phone_ownership_image' => ['required', 'image', 'max:8192'],

            // ---------------------------------------------
            // LOCATION
            // ---------------------------------------------
            'region_id' => ['required', 'integer', 'exists:regions,id'],
            'city_id' => ['required', 'integer', 'exists:cities,id'],
            'district_id' => ['nullable', 'integer', 'exists:districts,id'],
            'map_location' => ['required', 'string', 'max:1000'],

            // ---------------------------------------------
            // BANK INFORMATION
            // ---------------------------------------------
            'bank_name' => ['required', 'string', 'max:255'],
            'beneficiary_name' => ['required', 'string', 'max:255'],

            'account_number' => [
                'required', 'string',
                'regex:/^[0-9]{8,20}$/', // Saudi account numbers vary by bank
            ],

            'iban' => [
                'required', 'string',
                'regex:/^SA[0-9]{22}$/', // SA + 22 digits = 24 chars total
            ],

            // ---------------------------------------------
            // STATUS
            // ---------------------------------------------
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة',
            'email.unique' => 'البريد الإلكتروني مستخدم بالفعل',
            'phone.regex' => 'رقم الجوال يجب أن يبدأ بـ 05 ويتكون من 10 أرقام',
            'phone.unique' => 'رقم الجوال مستخدم بالفعل',
            'commercial_registration_number.regex' => 'رقم السجل التجاري يجب أن يكون 10 أرقام',
            'tax_number.regex' => 'الرقم الضريبي يجب أن يكون 15 رقماً ويبدأ بالرقم 3',
            'municipality_license_number.regex' => 'رقم رخصة البلدية يجب أن يكون بين 8 و 12 رقماً',
            'account_number.regex' => 'رقم الحساب يجب أن يكون بين 8 و 20 رقماً',
            'iban.regex' => 'رقم الآيبان يجب أن يبدأ بـ SA ويكون مكوناً من 24 حرفاً',
            'commercial_expiry_date.after' => 'تاريخ انتهاء السجل التجاري يجب أن يكون بعد تاريخ الإصدار',
            'municipality_expiry_date.after' => 'تاريخ انتهاء البلدية يجب أن يكون بعد تاريخ الإصدار',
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
