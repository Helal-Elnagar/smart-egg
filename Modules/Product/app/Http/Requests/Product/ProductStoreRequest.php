<?php

namespace Modules\Product\App\Http\Requests\Product;

use App\Http\Requests\BasicAdminRequest;
use Illuminate\Foundation\Http\FormRequest;

class ProductStoreRequest extends BasicAdminRequest
{

    public function rules(): array
    {
        $default_lang = config('app.locale', 'ar');

        return [
            'name' => 'required|array',
            "name.{$default_lang}" => 'required|string|max:191',
            'name.*' => 'required|string|max:191',
            'description' => 'required|array',
            "description.{$default_lang}" => 'required|string|max:191',
            'description.*' => 'required|string|max:191',
            'is_active' => 'required|boolean',
            'image' => 'nullable|image',
            'parent_category_id' => ['required', 'exists:categories,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'discount_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'is_refunded' => ['boolean'],
        ];
    }
}


