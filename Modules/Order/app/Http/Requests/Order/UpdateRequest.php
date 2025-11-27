<?php

namespace Modules\Order\App\Http\Requests\Order;

use App\Http\Requests\BasicAdminRequest;
use Modules\Order\Enums\OrderStatus;
use Modules\Order\Enums\PaymentMethod;

class UpdateRequest extends BasicAdminRequest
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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $orderId = $this->route('order');
        
        return [
            'user_id' => ['required', 'exists:users,id'],
            'delivery_id' => ['nullable', 'exists:users,id'],
            'coupon_id' => ['nullable', 'exists:coupons,id'],
            'order_number' => ['nullable', 'string', 'max:255', 'unique:orders,order_number,' . $orderId],
            'status' => ['required', 'string', 'in:' . implode(',', OrderStatus::values())],
            'payment_method_id' => ['nullable', 'exists:payment_methods,id'],
            'subtotal' => ['nullable', 'numeric', 'min:0'],
            'vat_amount' => ['nullable', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'total' => ['nullable', 'numeric', 'min:0'],
            'paid_at' => ['nullable', 'date'],
            'order_items' => ['required', 'array', 'min:1'],
            'order_items.*.product_id' => ['required', 'exists:products,id'],
            'order_items.*.quantity' => ['required', 'integer', 'min:1'],
            'order_items.*.price' => ['required', 'numeric', 'min:0'],
            'order_items.*.total' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}



