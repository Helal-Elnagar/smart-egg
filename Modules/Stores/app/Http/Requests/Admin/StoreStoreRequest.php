<?php

namespace Modules\Stores\App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'mobile_number' => ['required', 'string', 'max:30', 'unique:stores,mobile_number', 'regex:/^0?5[0-9]{8}$/'],
            'email' => ['required', 'email', 'unique:stores,email'],
            'password' => ['required', 'string', 'min:8'],
            'region_id' => ['required', 'integer', 'exists:regions,id'],
            'city_id' => ['required', 'integer', 'exists:cities,id'],
            'account_type' => ['required', 'in:grocery,poultry_shop,supermarket'],
            'commercial_registration_number' => ['required', 'string', 'max:255'],
            'commercial_registration_image' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'registration_issue_date' => ['required', 'date'],
            'registration_expiry_date' => ['required', 'date', 'after:registration_issue_date'],
            'tax_number' => ['required', 'string', 'max:255'],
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
        ];
    }
}
