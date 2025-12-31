<?php

namespace Modules\Order\Repositories;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Modules\Order\Enums\OrderStatus;
use Modules\Order\Models\Order;

/**
 * OrderRepository
 *
 * Handles all database operations for orders
 * Following the Repository pattern for data access layer
 */
class OrderRepository
{
    /**
     * Create a new order
     */
    public function create(array $data): Order
    {
        return Order::create($data);
    }

    /**
     * Find an order by ID
     */
    public function find(int $id): ?Order
    {
        return Order::find($id);
    }

    /**
     * Find an order by ID or fail
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function findOrFail(int $id): Order
    {
        return Order::findOrFail($id);
    }

    /**
     * Get all orders for a given user with optional filters
     */
    public function getUserOrders($user, array $filters = []): Collection
    {
        $query = $user->orders();

        if (isset($filters['status'])) {
            $status = $filters['status'];
            if ($status === 'pending') {
                $query->whereIn('status', [OrderStatus::PENDING->value, OrderStatus::PROCESSING->value]);
            } elseif ($status === 'ongoing') {
                $query->whereIn('status', [OrderStatus::PROCESSED->value, OrderStatus::DELIVERING->value, OrderStatus::PROBLEM->value]);
            } elseif ($status === 'completed') {
                $query->whereIn('status', [OrderStatus::DELIVERED->value, OrderStatus::CANCELLED->value]);
            } else {
                $query->where('status', $status);
            }
        }

        $sortBy = $filters['sort_by'] ?? 'latest';
        $query->orderBy('created_at', $sortBy === 'oldest' ? 'asc' : 'desc');

        return $query->get();
    }

    /**
     * Get a single order for a user by order ID
     */
    public function getUserOrder($user, int $orderId): ?Order
    {
        return $user->orders()
            ->with([
                'orderItems.product',
                'coupon',
                'paymentMethod',
                'reason',
                'rate',
            ])
            ->find($orderId);
    }

    /**
     * Create order items for an order
     * Fetches product price from database
     *
     * @param  array  $items  Array of order items with product_variant_id and quantity
     */
    public function createOrderItems(Order $order, array $items): void
    {
        foreach ($items as $item) {
            $productVariantId = $item['product_variant_id'] ?? null;
            $quantity = $item['quantity'] ?? 0;

            if (! $productVariantId || $quantity <= 0) {
                continue;
            }

            // Fetch product variant from database to get the price
            $variant = \Modules\Product\Models\ProductVariant::with('product')->find($productVariantId);
            if (! $variant) {
                continue;
            }

            // Use variant price
            $price = $variant->price;
            $total = $quantity * $price;

            $order->orderItems()->create([
                'product_id' => $variant->product_id,
                'product_variant_id' => $variant->id,
                'quantity' => $quantity,
                'price' => $price,
                'total' => $total,
            ]);
        }
    }

    /**
     * Update an order
     */
    public function update(Order $order, array $data): Order
    {
        $order->update($data);

        return $order;
    }

    public function getDeliveryOrders(int $deliveryUserId, ?string $status, ?string $search): Collection
    {
        // TODO: Re-implement delivery assignment logic since delivery_id column was removed
        return new Collection;

        /*
        $query = Order::with([
            'user',
            'orderItems',
            'orderItems.product',
        ])
            ->where('delivery_id', $deliveryUserId)
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->when($search, function ($q) use ($search) {
                $q->where(function ($subQuery) use ($search) {
                    $subQuery->where('order_number', 'LIKE', "%{$search}%")
                        ->orWhereHas('user', fn ($q2) => $q2->where('name', 'LIKE', "%{$search}%"));
                });
            })
            ->latest();

        return $query->get();
        */
    }

    /**
     * Get single delivery order
     */
    public function getDeliveryOrder(int $deliveryUserId, int $orderId): ?Order
    {
        // TODO: Re-implement delivery assignment logic since delivery_id column was removed
        return null;

        /*
        return Order::with([
            'user',
            'orderItems.product',
            'address',
            'address.city',
            'address.district',
            'city', // For gift orders without address
            'branch',
        ])
            ->whereIn('status', ['pending', 'new', 'delivered', 'confirmed', 'problem'])
            ->where('delivery_id', $deliveryUserId)
            ->find($orderId);
        */
    }
}
