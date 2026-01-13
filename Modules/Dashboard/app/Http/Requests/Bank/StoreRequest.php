<?php

namespace Modules\Dashboard\App\Http\Requests\Bank;

use App\Http\Requests\BasicAdminRequest;

class StoreRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'name'           => ['required', 'string', 'max:255'],
            'is_active'      => ['nullable', 'boolean'],
            'image'          => ['nullable', 'image', 'max:4096'],

            'account_number' => ['required', 'string', 'max:255'],
            'branch_address' => ['required', 'string', 'max:255'],

            // Saudi IBAN only
            'iban'           => [
                'required',
                'string',
                'regex:/^SA[0-9]{22}$/'
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->iban) {
            $this->merge([
                'iban' => strtoupper(str_replace(' ', '', $this->iban)),
            ]);
        }
    }

    public function messages(): array
    {
        return [
            // name
            'name.required' => __('bank.validation.name.required'),
            'name.string'   => __('bank.validation.name.string'),
            'name.max'      => __('bank.validation.name.max'),

            // is_active
            'is_active.boolean' => __('bank.validation.is_active.boolean'),

            // image
            'image.image' => __('bank.validation.image.image'),
            'image.max'   => __('bank.validation.image.max'),

            // account number
            'account_number.required' => __('bank.validation.account_number.required'),
            'account_number.string'   => __('bank.validation.account_number.string'),
            'account_number.max'      => __('bank.validation.account_number.max'),

            // branch address
            'branch_address.required' => __('bank.validation.branch_address.required'),
            'branch_address.string'   => __('bank.validation.branch_address.string'),
            'branch_address.max'      => __('bank.validation.branch_address.max'),

            // iban
            'iban.required' => __('bank.validation.iban.required'),
            'iban.string'   => __('bank.validation.iban.string'),
            'iban.regex'    => __('bank.validation.iban.regex'),
        ];
    }
}
