<?php

namespace Modules\Coupon\App\Http\Requests\Coupon;

use App\Http\Requests\BasicAdminRequest;

class UpdateRequest extends BasicAdminRequest
{
    
    public function rules(): array
    {
        $couponId = $this->route('coupon');
        
        return [
            'code' => ['required', 'string', 'max:255', 'unique:coupons,code,' . $couponId],
            'discount_amount' => ['nullable', 'numeric', 'min:0', 'required_without:discount_percent'],
            'discount_percent' => ['nullable', 'integer', 'min:0', 'max:100', 'required_without:discount_amount'],
            'min_purchase' => ['nullable', 'numeric', 'min:0'],
            'valid_from' => ['nullable', 'date'],
            'valid_until' => ['nullable', 'date', 'after_or_equal:valid_from'],
            'usage_times' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }


     /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Handle checkbox: when checkbox is checked, it sends "1", when unchecked, only hidden input sends "0"
        // Laravel may receive this as an array if both are sent, or as a single value
        $isActive = $this->input('is_active', false);
        
        // Convert to boolean: check if value is "1", 1, true, or contains "1" in array
        if (is_array($isActive)) {
            // Multiple values sent: if "1" or 1 is in array, checkbox was checked
            $this->merge(['is_active' => in_array('1', $isActive, true) || in_array(1, $isActive, true)]);
        } else {
            // Single value: convert string/integer to boolean
            // "1", 1, "true", "on", "yes" → true
            // "0", 0, "false", "off", "no", null, "" → false
            $this->merge(['is_active' => filter_var($isActive, FILTER_VALIDATE_BOOLEAN)]);
        }
    }
}



