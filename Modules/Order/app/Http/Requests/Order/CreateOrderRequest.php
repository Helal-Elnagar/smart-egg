<?php

namespace Modules\Order\App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;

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
     *
     * @return bool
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
            // Client provides: Order items (required)
            'order_items' => ['required', 'array', 'min:1'],
            'order_items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'order_items.*.quantity' => ['required', 'integer', 'min:1', 'max:999'],

            // Client provides: Optional order details
            'coupon_id' => ['nullable', 'integer', 'exists:coupons,id'],
            'payment_method_id' => ['nullable', 'integer', 'exists:payment_methods,id'],
        ];
    }

    /**
     * Get custom validation messages for API responses.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'order_items.required' => 'يجب تحديد المنتجات المطلوبة',
            'order_items.array' => 'المنتجات يجب أن تكون قائمة',
            'order_items.min' => 'يجب اختيار منتج واحد على الأقل',
            'order_items.*.product_id.required' => 'معرف المنتج مطلوب',
            'order_items.*.product_id.exists' => 'المنتج غير موجود',
            'order_items.*.quantity.required' => 'الكمية مطلوبة',
            'order_items.*.quantity.min' => 'الكمية يجب أن تكون 1 على الأقل',
            'order_items.*.quantity.max' => 'الكمية لا يمكن أن تتجاوز 999',
            'coupon_id.exists' => 'كود الخصم غير صحيح',
            'payment_method_id.exists' => 'طريقة الدفع غير موجودة',
        ];
    }

    /**
     * Handle a failed validation attempt for API requests.
     * Returns JSON error response instead of redirecting.
     *
     * @param Validator $validator
     * @return void
     */
    protected function failedValidation(Validator $validator)
    {
        throw new \Illuminate\Validation\ValidationException($validator);
    }
}



