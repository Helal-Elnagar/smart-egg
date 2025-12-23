<?php

namespace Modules\Order\App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

/**
 * CreateOrderRequest
 *
 * Validates order creation requests from API clients.
 * Optimized for API usage with JSON responses for validation errors.
 */
class CreateOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // User must be authenticated (handled by auth:sanctum middleware)
        return auth()->check();
    }

    /**
     * Get the validation rules for API order creation.
     *
     * Client only provides:
     * - order_items (required): products they want to order with quantity
     *   - product_id: ID of the product
     *   - quantity: how many units
     * - coupon_id (optional): discount coupon
     * - payment_method_id (optional): how they want to pay
     *
     * Backend automatically:
     * - Fetches product price from database
     * - Calculates subtotal, vat_amount, discount, total
     * - Generates order_number, status, paid_at
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            'payment_method_id' => ['required', 'integer', 'exists:payment_methods,id'],
            'address_id' => ['required', 'integer', 'exists:addresses,id'],

        ];
    }

      public function messages(): array
    {
        return [
            'payment_method_id.required' => 'حقل طريقة الدفع مطلوب.',
            'payment_method_id.integer'  => 'حقل طريقة الدفع يجب أن يكون رقماً.',
            'payment_method_id.exists'   => 'طريقة الدفع المحددة غير موجودة.',

            'address_id.required' => 'حقل العنوان مطلوب.',
            'address_id.integer'  => 'حقل العنوان يجب أن يكون رقماً.',
            'address_id.exists'   => 'العنوان المحدد غير موجود.',
        ];
    }
}
