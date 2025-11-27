<?php

namespace Modules\Order\Enums;

enum PaymentMethod: string
{
    case CASH = 'cash';
    case CREDIT_CARD = 'credit_card';
    case DEBIT_CARD = 'debit_card';
    case BANK_TRANSFER = 'bank_transfer';
    case PAYPAL = 'paypal';
    case STRIPE = 'stripe';
    case MOBILE_PAYMENT = 'mobile_payment';

    /**
     * Get all payment method values as array
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get label for the payment method
     */
    public function label(): string
    {
        return match($this) {
            self::CASH => trans('order::orders.payment_cash'),
            self::CREDIT_CARD => trans('order::orders.payment_credit_card'),
            self::DEBIT_CARD => trans('order::orders.payment_debit_card'),
            self::BANK_TRANSFER => trans('order::orders.payment_bank_transfer'),
            self::PAYPAL => trans('order::orders.payment_paypal'),
            self::STRIPE => trans('order::orders.payment_stripe'),
            self::MOBILE_PAYMENT => trans('order::orders.payment_mobile_payment'),
        };
    }

    /**
     * Check if payment method is valid
     */
    public static function isValid(string $value): bool
    {
        return in_array($value, self::values(), true);
    }

    /**
     * Get payment method from value
     */
    public static function fromValue(string $value): ?self
    {
        return self::tryFrom($value);
    }
}

