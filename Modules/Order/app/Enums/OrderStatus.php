<?php

namespace Modules\Order\Enums;

enum OrderStatus: string
{
    case PENDING = 'pending';
    case PROCESSING = 'processing';
    case PROCESSED = 'processed';
    case DELIVERING = 'delivering';
    case PROBLEM = 'problem';
    case REQUEST_CANCEL = 'request_cancel';
    case CANCELLED = 'cancelled';
    case DELIVERED = 'delivered';

    /**
     * Get all status values as array
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get label for the status
     */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => __('Pending'),
            self::PROCESSING => __('Processing'),
            self::PROCESSED => __('Processed'),
            self::DELIVERING => __('Delivering'),
            self::PROBLEM => __('Problem'),
            self::REQUEST_CANCEL => __('Request Cancel'),
            self::CANCELLED => __('Cancelled'),
            self::DELIVERED => __('Delivered'),
        };
    }

    /**
     * Get badge color class for the status
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::PENDING => 'warning',
            self::PROCESSING => 'info',
            self::PROCESSED => 'primary',
            self::REQUEST_CANCEL => 'warning',
            self::DELIVERING => 'info',
            self::PROBLEM => 'danger',
            self::CANCELLED => 'danger',
            self::DELIVERED => 'success',
        };
    }

    /**
     * Check if status is valid
     */
    public static function isValid(string $value): bool
    {
        return in_array($value, self::values(), true);
    }

    /**
     * Get status from value
     */
    public static function fromValue(string $value): ?self
    {
        return self::tryFrom($value);
    }

    /**
     * Check if a status transition is valid
     * Defines the workflow/cycle for order statuses
     */
    public function canTransitionTo(OrderStatus $newStatus): bool
    {
        // Define valid transitions for each status
        $validTransitions = match ($this) {
            self::PENDING => [
                self::PROCESSING,
                self::CANCELLED,
            ],
            self::PROCESSING => [
                self::PROCESSED,
                self::PROBLEM,
                self::CANCELLED,
            ],
            self::PROCESSED => [
                self::DELIVERING,
                self::PROBLEM,
                self::CANCELLED,
            ],
            self::DELIVERING => [
                self::DELIVERED,
                self::PROBLEM,
                self::CANCELLED,
            ],
            self::DELIVERED => [
                self::PROBLEM, // In case marked delivered by mistake?
            ],
            self::PROBLEM => [
                self::PROCESSING,
                self::PROCESSED,
                self::DELIVERING,
                self::CANCELLED,
            ],
            self::CANCELLED => [],
        };

        return in_array($newStatus, $validTransitions, true);
    }

    /**
     * Get all valid next statuses for the current status
     */
    public function getValidNextStatuses(): array
    {
        return match ($this) {
            self::PENDING => [
                self::PROCESSING,
                self::CANCELLED,
            ],
            self::PROCESSING => [
                self::PROCESSED,
                self::PROBLEM,
                self::CANCELLED,
            ],
            self::PROCESSED => [
                self::DELIVERING,
                self::PROBLEM,
                self::CANCELLED,
            ],
            self::DELIVERING => [
                self::DELIVERED,
                self::PROBLEM,
                self::CANCELLED,
            ],
            self::DELIVERED => [
                self::PROBLEM,
            ],
            self::PROBLEM => [
                self::PROCESSING,
                self::PROCESSED,
                self::DELIVERING,
                self::CANCELLED,
            ],
            self::CANCELLED => [],
        };
    }
}
