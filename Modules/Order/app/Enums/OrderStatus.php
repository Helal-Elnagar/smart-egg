<?php

namespace Modules\Order\Enums;

enum OrderStatus: string
{
    case PENDING = 'pending';
    case NEW = 'new';
    case ASSIGNED_TO_DELIVERY = 'assigned_to_delivery';
    case OUT_FOR_DELIVERY = 'out_for_delivery';
    case DELIVERED = 'delivered';
    case COMPLETED = 'completed';
    case REQUEST_CANCEL = 'request_cancel';
    case CANCELLED = 'cancelled';
    case PROBLEM = 'problem';
    case REQUEST_REFUND = 'request_refund';
    case REFUNDED = 'refunded';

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
            self::NEW => __('New'),
            self::ASSIGNED_TO_DELIVERY => __('Assigned to Delivery'),
            self::OUT_FOR_DELIVERY => __('Out for Delivery'),
            self::DELIVERED => __('Delivered'),
            self::COMPLETED => __('Completed'),
            self::REQUEST_CANCEL => __('Request Cancel'),
            self::CANCELLED => __('Cancelled'),
            self::PROBLEM => __('Problem'),
            self::REQUEST_REFUND => __('Request Refund'),
            self::REFUNDED => __('Refunded'),
        };
    }

    /**
     * Get badge color class for the status
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::PENDING => 'warning',
            self::NEW => 'primary',
            self::ASSIGNED_TO_DELIVERY => 'info',
            self::OUT_FOR_DELIVERY => 'info',
            self::DELIVERED => 'success',
            self::COMPLETED => 'success',
            self::REQUEST_CANCEL => 'warning',
            self::CANCELLED => 'danger',
            self::PROBLEM => 'danger',
            self::REQUEST_REFUND => 'warning',
            self::REFUNDED => 'secondary',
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
            // Pending can transition to: new, cancelled, request_cancel
            self::PENDING => [
                self::NEW,
                self::CANCELLED,
                self::REQUEST_CANCEL,
            ],
            // New can transition to: assigned_to_delivery, cancelled, request_cancel, problem
            self::NEW => [
                self::ASSIGNED_TO_DELIVERY,
                self::CANCELLED,
                self::REQUEST_CANCEL,
                self::PROBLEM,
            ],
            // Assigned to delivery can transition to: out_for_delivery, cancelled, request_cancel, problem
            self::ASSIGNED_TO_DELIVERY => [
                self::OUT_FOR_DELIVERY,
                self::CANCELLED,
                self::REQUEST_CANCEL,
                self::PROBLEM,
            ],
            // Out for delivery can transition to: delivered, cancelled, problem
            self::OUT_FOR_DELIVERY => [
                self::DELIVERED,
                self::CANCELLED,
                self::PROBLEM,
            ],
            // Delivered can transition to: completed, problem, request_refund
            self::DELIVERED => [
                self::COMPLETED,
                self::PROBLEM,
                self::REQUEST_REFUND,
            ],
            // Completed can transition to: request_refund, refunded
            self::COMPLETED => [
                self::REQUEST_REFUND,
                self::REFUNDED,
            ],
            // Request cancel can transition to: cancelled, new (if cancellation is rejected)
            self::REQUEST_CANCEL => [
                self::CANCELLED,
                self::NEW,
            ],
            // Cancelled is a terminal state - no transitions allowed
            self::CANCELLED => [],
            // Problem can transition to: new, assigned_to_delivery, cancelled, request_refund
            self::PROBLEM => [
                self::NEW,
                self::ASSIGNED_TO_DELIVERY,
                self::CANCELLED,
                self::REQUEST_REFUND,
            ],
            // Request refund can transition to: refunded, completed (if refund is rejected)
            self::REQUEST_REFUND => [
                self::REFUNDED,
                self::COMPLETED,
            ],
            // Refunded is a terminal state - no transitions allowed
            self::REFUNDED => [],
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
                self::NEW,
                self::CANCELLED,
                self::REQUEST_CANCEL,
            ],
            self::NEW => [
                self::ASSIGNED_TO_DELIVERY,
                self::CANCELLED,
                self::REQUEST_CANCEL,
                self::PROBLEM,
            ],
            self::ASSIGNED_TO_DELIVERY => [
                self::OUT_FOR_DELIVERY,
                self::CANCELLED,
                self::REQUEST_CANCEL,
                self::PROBLEM,
            ],
            self::OUT_FOR_DELIVERY => [
                self::DELIVERED,
                self::CANCELLED,
                self::PROBLEM,
            ],
            self::DELIVERED => [
                self::COMPLETED,
                self::PROBLEM,
                self::REQUEST_REFUND,
            ],
            self::COMPLETED => [
                self::REQUEST_REFUND,
                self::REFUNDED,
            ],
            self::REQUEST_CANCEL => [
                self::CANCELLED,
                self::NEW,
            ],
            self::CANCELLED => [],
            self::PROBLEM => [
                self::NEW,
                self::ASSIGNED_TO_DELIVERY,
                self::CANCELLED,
                self::REQUEST_REFUND,
            ],
            self::REQUEST_REFUND => [
                self::REFUNDED,
                self::COMPLETED,
            ],
            self::REFUNDED => [],
        };
    }

    /**
     * Check if status is a terminal state (no further transitions)
     */
    public function isTerminal(): bool
    {
        return in_array($this, [self::CANCELLED, self::REFUNDED], true);
    }
}
