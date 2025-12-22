<?php

namespace Modules\Auction\App\Http\Requests\Api;

use App\Http\Requests\BasicRequest;

class SupplierSubmitOfferRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'price' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
