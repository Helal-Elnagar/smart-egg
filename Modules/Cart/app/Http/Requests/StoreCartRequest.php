<?php

namespace Modules\Cart\App\Http\Requests;

use App\Http\Requests\BasicRequest;

class StoreCartRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer',
        ];
    }
}


