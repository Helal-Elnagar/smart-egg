<?php

namespace Modules\Auction\App\Http\Requests\Api;

use App\Http\Requests\BasicRequest;

class OrganizationCancelRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'reason_id' => ['nullable', 'integer', 'exists:reasons,id', 'required_without:reason_notes'],
            'reason_notes' => ['nullable', 'string', 'max:1000', 'required_without:reason_id'],
        ];
    }
}

