<?php

namespace Modules\Order\Repositories;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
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
    public function getUserOrders(User $user, array $filters = []): Collection
    {
        $query = $user->orders();

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $sortBy = $filters['sort_by'] ?? 'latest';
        $query->orderBy('created_at', $sortBy === 'oldest' ? 'asc' : 'desc');

        return $query->get();
    }

    /**
     * Get a single order for a user by order ID
     */
    public function getUserOrder(User $user, int $orderId): ?Order
    {
        return $user->orders()
            ->with([
                'orderItems.product',
                'coupon',
                'paymentMethod',
                'reason',
            ])
            ->find($orderId);
    }

    /**
     * Create order items for an order
     * Fetches product price from database
     *
     * @param  array  $items  Array of order items with product_id and quantity
     */
    public function createOrderItems(Order $order, array $items): void
    {
        foreach ($items as $item) {
            $productId = $item['product_id'] ?? null;
            $quantity = $item['quantity'] ?? 0;

            if (! $productId || $quantity <= 0) {
                continue;
            }

            // Fetch product from database to get the price
            $product = \Modules\Product\Models\Product::find($productId);
            if (! $product) {
                continue;
            }

            // Use final_price (which includes discount) or base_price
            $price = $product->final_price ?? $product->base_price ?? 0;
            $total = $quantity * $price;

            $order->orderItems()->create([
                'product_id' => $productId,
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
    }

    /**
     * Get single delivery order
     */
    public function getDeliveryOrder(int $deliveryUserId, int $orderId): ?Order
    {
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
    }
}
