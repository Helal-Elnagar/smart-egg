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
            'full_name' => ['sometimes', 'string', 'max:255'],
            'mobile_number' => ['sometimes', 'string', 'max:30', 'unique:stores,mobile_number,'.$id],
            'email' => ['sometimes', 'email', 'unique:stores,email,'.$id],
            'password' => ['sometimes', 'string', 'min:8'],
            'region_id' => ['sometimes', 'integer', 'exists:regions,id'],
            'city_id' => ['sometimes', 'integer', 'exists:cities,id'],
            'account_type' => ['sometimes', 'in:grocery,poultry_shop,supermarket'],
            'commercial_registration_number' => ['sometimes', 'string', 'max:255'],
            'commercial_registration_image' => ['sometimes', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'registration_issue_date' => ['sometimes', 'date'],
            'registration_expiry_date' => ['sometimes', 'date', 'after:registration_issue_date'],
            'tax_number' => ['sometimes', 'string', 'max:255'],
            'account_status' => ['sometimes', 'in:pending,reviewed,approved,rejected'],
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
