<?php

namespace Modules\Order\App\Http\Requests\Order;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Modules\Order\Enums\OrderStatus;

/**
 * CreateOrderRequest
 *
 * Validates order creation requests from API clients.
 * Optimized for API usage with JSON responses for validation errors.
 */
class UpdateOrderStatusRequest extends FormRequest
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

  
    
   public function rules(): array
{
    return [
        'status' => ['required', new Enum(OrderStatus::class)],
    ];  
}

}



