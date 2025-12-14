<?php

namespace Modules\Product\App\Http\Requests\Product;

use App\Http\Requests\BasicAdminRequest;

class ProductStoreRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:191'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
            'image' => 'nullable|image',
            'product_type' => ['required', 'in:egg,meat,organics'],
            'unit_ids' => ['nullable', 'array'],
            'unit_ids.*' => ['integer', 'exists:units,id'],
            'packaging_ids' => ['nullable', 'array'],
            'packaging_ids.*' => ['integer', 'exists:packaging,id'],
        ];
    }
}
