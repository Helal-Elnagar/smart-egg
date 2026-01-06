<?php

namespace Modules\Supplier\App\Http\Requests\Suppliers;

use App\Http\Requests\BasicAdminRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('suppliers', 'email')->ignore($this->route('supplier'))],
            'phone' => [
                'required',
                'string',
                'regex:/^0?5[0-9]{8}$/',
                Rule::unique('suppliers', 'phone')->ignore($this->route('supplier')),
            ],
            'password' => ['nullable', 'string', 'min:8'],
            'account_type' => ['required', 'string', 'in:farm,factory,supplier'],
            'product_types' => ['nullable', 'array'],
            'product_types.*' => ['string', 'in:poultry_meat,eggs,organic'],
            'logo' => ['nullable', 'image', 'max:4096'],

            'commercial_registration_number' => ['nullable', 'string', 'max:255'],
            'commercial_issue_date' => ['nullable', 'date'],
            'commercial_expiry_date' => ['nullable', 'date'],
            'commercial_document' => ['nullable', 'image', 'max:8192'],

            'tax_certificate_image' => ['nullable', 'image', 'max:8192'],
            'tax_number' => ['nullable', 'string', 'max:255'],

            'municipality_license_number' => ['nullable', 'string', 'max:255'],
            'municipality_issue_date' => ['nullable', 'date'],
            'municipality_expiry_date' => ['nullable', 'date'],
            'municipality_license_image' => ['nullable', 'image', 'max:8192'],

            'phone_ownership_image' => ['nullable', 'image', 'max:8192'],

            'region_id' => ['nullable', 'integer'],
            'city_id' => ['nullable', 'integer'],
            'map_location' => ['nullable', 'string', 'max:1000'],

            'bank_name' => ['nullable', 'string', 'max:255'],
            'beneficiary_name' => ['nullable', 'string', 'max:255'],
            'account_number' => ['nullable', 'string', 'max:255'],
            'iban' => ['nullable', 'string', 'max:255'],

            'is_active' => ['nullable', 'boolean'],
            'review_status' => ['required', 'string', 'in:Pending,Approved,Rejected'],
        ];
    }
}
