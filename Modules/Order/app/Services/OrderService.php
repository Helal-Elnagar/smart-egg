<?php

namespace Modules\Order\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Order\Enums\OrderStatus;
use Modules\Order\Models\Order;
use Modules\Order\Repositories\OrderRepository;

class OrderService
{
    protected $orderRepository;

    public function __construct(
        OrderRepository $orderRepository,
    ) {
        $this->orderRepository = $orderRepository;
    }

    /**
     * Get all orders for a user with optional filters
     *
     * @return \Illuminate\Database\Eloquent\Collection|LengthAwarePaginator
     */
    public function getUserOrders(User $user, array $filters = [])
    {
        return $this->orderRepository->getUserOrders($user, $filters);
    }

    public function getUserOrder(User $user, int $orderId)
    {
        return $this->orderRepository->getUserOrder($user, $orderId);
    }

    public function createOrder(User $user, array $data): Order
    {
        try {
            // Extract order items from data
            $orderItems = $data['order_items'] ?? [];
            unset($data['order_items']);

            // Add user_id to order data
            $data['user_id'] = $user->id;

            // Generate order number if not provided
            if (empty($data['order_number'])) {
                $data['order_number'] = $this->generateOrderNumber();
            }

            // Calculate order totals
            $subtotal = $this->calculateSubtotal($orderItems);
            $vatAmount = $this->calculateVAT($subtotal);
            $discount = $this->calculateDiscount($subtotal, $data['coupon_id'] ?? null);

            // Pull wallet deduction from user's cart, if present
            $cart = \Modules\Cart\Models\Cart::where('user_id', $user->id)->first();
            $walletDeduction = (float) ($data['wallet_deduction'] ?? ($cart?->wallet_deduction ?? 0));

            $payableBeforeWallet = $subtotal + $vatAmount - $discount;
            if ($walletDeduction > $payableBeforeWallet) {
                $walletDeduction = $payableBeforeWallet;
            }

            $total = $payableBeforeWallet - $walletDeduction;

            // Add calculated fields to order data
            $data['subtotal'] = $subtotal;
            $data['vat_amount'] = $vatAmount;
            $data['discount'] = $discount;
            $data['total'] = $total;
            $data['wallet_deduction'] = $walletDeduction;

            // Set default status if not provided
            if (empty($data['status'])) {
                $data['status'] = 'pending';
            }

            // Create the order
            $order = $this->orderRepository->create($data);

            // Create order items
            if (! empty($orderItems)) {
                $this->orderRepository->createOrderItems($order, $orderItems);
            }

            // Reload order with relationships
            return $order->load([
                'orderItems.product',
                'coupon',
                'paymentMethod',
                'reason',
            ]);
        } catch (\Exception $e) {
            throw new \Exception('Failed to create order: '.$e->getMessage());
        }
    }

    /**
     * Generate a unique order number
     */
    protected function generateOrderNumber(): string
    {
        $prefix = 'ORD';
        $timestamp = now()->format('YmdHis');
        $random = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);

        return $prefix.$timestamp.$random;
    }

    /**
     * Calculate subtotal from order items
     * Fetches product price from database
     *
     * @param  array  $orderItems  Array of items with product_id and quantity
     */
    private function calculateSubtotal(array $orderItems): float
    {
        $subtotal = 0;

        foreach ($orderItems as $item) {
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
            $subtotal += ($quantity * $price);
        }

        return round($subtotal, 2);
    }

    /**
     * Calculate VAT (15% of subtotal)
     */
    private function calculateVAT(float $subtotal): float
    {
        $vatRate = 0.15; // 15% VAT

        return round($subtotal * $vatRate, 2);
    }

    /**
     * Calculate discount from coupon
     */
    private function calculateDiscount(float $subtotal, ?int $couponId): float
    {
        if (! $couponId) {
            return 0;
        }

        try {
            $coupon = \Modules\Coupon\Models\Coupon::find($couponId);

            if (! $coupon || ! $coupon->is_active) {
                return 0;
            }

            // Check if coupon is valid (date range)
            if (! $coupon->isValid()) {
                return 0;
            }

            // Check minimum purchase requirement
            if ($coupon->min_purchase && $subtotal < $coupon->min_purchase) {
                return 0;
            }

            // Calculate discount based on coupon type
            // Use the coupon's calculateDiscount method
            return $coupon->calculateDiscount($subtotal);
        } catch (\Exception $e) {
            return 0;
        }
    }

    // delivey orders section

    public function getDeliveryOrders(int $deliveryUserId, ?string $status = null, ?string $search = null)
    {
        return Order::with(['user', 'orderItems.product'])
            ->where('delivery_id', $deliveryUserId)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search, fn ($q) => $q->where(function ($subQuery) use ($search) {
                $subQuery->where('order_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('user', fn ($q2) => $q2->where('name', 'LIKE', "%{$search}%"));
            }))
            ->latest()
            ->get();
    }

    public function getDeliveryOrder(int $deliveryUserId, int $orderId): ?Order
    {
        return Order::with(['user', 'orderItems.product', 'address.city', 'address.district'])
            ->where('delivery_id', $deliveryUserId)
            ->find($orderId);
    }

    public function updateDeliveryOrderStatus(int $orderId, string $newStatus)
    {
        $user = auth()->user();
        if (! $user) {
            return null;
        }
        $order = Order::where('id', $orderId)
            ->when($user->type === 'delivery', fn ($q) => $q->where('delivery_id', $user->id))
            ->first();
        if (! $order) {
            return null;
        }
        if (! OrderStatus::isValid($newStatus)) {
            return false;
        }
        $currentStatus = $order->status;
        $currentEnum = OrderStatus::fromValue($currentStatus);
        $newEnum = OrderStatus::fromValue($newStatus);
        if ($currentEnum && ! $currentEnum->canTransitionTo($newEnum)) {
            return false;
        }
        $this->orderRepository->update($order, ['status' => $newStatus]);

        return $order->fresh();
    }
}
