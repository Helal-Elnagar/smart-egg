<?php

namespace Modules\Product\App\Http\Requests\Product;

use App\Http\Requests\BasicAdminRequest;

class ProductUpdateRequest extends BasicAdminRequest
{
    public function rules(): array
    {

        return [
            'name' => ['sometimes', 'string', 'max:191'],
            'description' => ['sometimes', 'string'],
            'is_active' => ['nullable', 'boolean', 'sometimes'],
            'image' => 'nullable|image',
            'product_type' => ['sometimes', 'in:egg,meat,organics'],
        ];
    }
}
