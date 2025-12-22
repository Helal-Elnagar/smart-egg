<?php

namespace Modules\Dashboard\Enums;

enum ReasonType: string
{
    case REFUND = 'refund';
    case CANCEL = 'cancel';
    case PROBLEM = 'problem';

    /**
     * Get all status values as array
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get label for the type
     */
    public function label(): string
    {
        return match ($this) {
            self::REFUND => __('Refund'),
            self::CANCEL => __('Cancelled'),
            self::PROBLEM => __('Problem'),
        };
    }

    /**
     * Get badge color class for the type
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::REFUND => 'warning',
            self::CANCEL => 'danger',
            self::PROBLEM => 'danger',
        };
    }

    /**
     * Check if type is valid
     */
    public static function isValid(string $value): bool
    {
        return in_array($value, self::values(), true);
    }

    /**
     * Get type from value
     */
    public static function fromValue(string $value): ?self
    {
        return self::tryFrom($value);
    }
}
