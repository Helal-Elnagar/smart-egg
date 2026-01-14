<?php

namespace Modules\Wallet\Enums;

enum TransactionType: string
{
    case DEPOSIT = 'deposit';
    case WITHDRAWAL = 'withdrawal';
    case TRANSFER = 'transfer';
    case PAYMENT = 'payment';
    case REFUND = 'refund';
    case ADDED = 'added';

    public function label(): string
    {
        return match ($this) {
            self::DEPOSIT => __('Deposit'),
            self::WITHDRAWAL => __('Withdrawal'),
            self::TRANSFER => __('Transfer'),
            self::PAYMENT => __('Payment'),
            self::REFUND => __('Refund'),
            self::ADDED => __('Added'),
        };
    }

    public function isCredit(): bool
    {
        return in_array($this, [self::DEPOSIT, self::REFUND, self::ADDED]);
    }

    public function isDebit(): bool
    {
        return in_array($this, [self::WITHDRAWAL, self::TRANSFER, self::PAYMENT]);
    }
}
