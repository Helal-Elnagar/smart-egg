<?php

namespace Modules\Cart\App\Http\Requests;

use App\Http\Requests\BasicRequest;

class UpdateCartRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'quantity' => 'required|integer',
        ];
    }
}


