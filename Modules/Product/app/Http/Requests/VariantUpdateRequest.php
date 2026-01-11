<?php

namespace Modules\Product\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VariantUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $product = $this->route('variant')->product;

        $rules = [
            'is_active' => 'nullable|boolean',
            'is_available' => 'nullable|boolean',
            'image' => 'nullable|image|max:10240', // Max 10MB
        ];

        if ($product->product_type === 'egg') {
            $rules['units_per_package'] = 'required|integer'; // Trays per carton
            $rules['items_per_unit'] = 'required|integer'; // Eggs per tray
            $rules['price'] = 'required|numeric|min:0'; // Price per carton
        } elseif ($product->product_type === 'meat') {
            $rules['weight'] = 'required|numeric|min:0'; // Carton Weight
            $rules['units_per_package'] = 'required|integer'; // Trays/Bags count
            $rules['price'] = 'required|numeric|min:0'; // Price per Kg
        } elseif ($product->product_type === 'organics') {
            $rules['weight'] = 'required|numeric|min:0'; // Bag Weight
            $rules['price'] = 'required|numeric|min:0'; // Price per Kg
        }

        return $rules;
    }
}
