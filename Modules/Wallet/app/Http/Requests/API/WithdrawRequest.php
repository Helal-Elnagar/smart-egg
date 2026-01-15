<?php

namespace Modules\Wallet\Http\Requests\API;

use App\Http\Requests\BasicRequest;

class WithdrawRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string|max:255',
            'iban' => 'required|string|max:100',
            'bank_account_number' => 'required|string|max:100',
            'bank_name' => 'required|string|max:100',
            'beneficiary_name' => 'required|string|max:100',
            'branch_name' => 'nullable|string|max:100',
        ];
    }

    public function attributes(): array
    {
        return [
            'amount' => __('amount'),
            'description' => __('description'),
            'iban' => __('IBAN Number'),
            'bank_account_number' => __('Bank Account Number'),
            'bank_name' => __('Bank Name'),
            'beneficiary_name' => __('Beneficiary Name'),
            'branch_name' => __('Branch Name'),
        ];
    }
}
