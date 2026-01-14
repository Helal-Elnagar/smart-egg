<?php

namespace Modules\Wallet\Http\Requests\Withdrawal;

use App\Http\Requests\BasicAdminRequest;
use Modules\Wallet\Enums\TransactionStatus;

class UpdateRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'status' => ['required', 'string', 'in:'.implode(',', [
                TransactionStatus::COMPLETED->value,
                TransactionStatus::FAILED->value,
            ])],
            'receipt' => ['nullable', 'image', 'max:2048'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => __('Status is required'),
            'status.in' => __('Status must be either completed or failed'),
        ];
    }
}
