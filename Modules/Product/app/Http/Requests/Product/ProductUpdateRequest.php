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
            'is_active' => ['sometimes', 'boolean'],
            'image' => 'nullable|image',
            'product_type' => ['sometimes', 'in:egg,meat,organics'],
            'unit_ids' => ['nullable', 'array'],
            'unit_ids.*' => ['integer', 'exists:units,id'],
            'packaging_ids' => ['nullable', 'array'],
            'packaging_ids.*' => ['integer', 'exists:packaging,id'],
        ];
    }
}
