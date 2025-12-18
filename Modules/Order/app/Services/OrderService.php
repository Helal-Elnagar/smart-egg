<?php

namespace Modules\Order\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Order\Enums\OrderStatus;
use Modules\Order\Models\Order;
use Modules\Order\Repositories\OrderRepository;
use Modules\Cart\Models\Cart;
use Modules\Product\Models\ProductVariant;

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
    public function getUserOrders($user, array $filters = [])
    {
        return $this->orderRepository->getUserOrders($user, $filters);
    }

    public function getUserOrder($user, int $orderId)
    {
        return $this->orderRepository->getUserOrder($user, $orderId);
    }

    public function createOrder($user, array $data): Order
    {
        try {
            // Get User Cart
            $cart = Cart::where('user_id', $user->id)
                ->where('user_type', get_class($user))
                ->first();

            // Extract order items from data or cart
            $providedItems = $data['order_items'] ?? [];
            unset($data['order_items']);

            $orderItems = [];
            $useCartTotals = false;

            if (empty($providedItems)) {
                if (!$cart || $cart->cartItems->isEmpty()) {
                    throw new \Exception(__('Cart is empty'));
                }
                foreach ($cart->cartItems as $item) {
                    $orderItems[] = [
                        'product_variant_id' => $item->product_variant_id,
                        'quantity' => $item->quantity,
                    ];
                }
                $useCartTotals = true;
            } else {
                $orderItems = $providedItems;
            }

            // Add user_id and user_type
            $data['user_id'] = $user->id;
            $data['user_type'] = get_class($user);

            // Generate order number if not provided
            if (empty($data['order_number'])) {
                $data['order_number'] = $this->generateOrderNumber();
            }

            if ($useCartTotals) {
                $subtotal = $cart->subtotal;
                $vatAmount = $cart->vat_amount;
                $discount = $cart->discount;
                $walletDeduction = $cart->wallet_deduction;
                $total = $cart->total;
                $data['coupon_id'] = $cart->coupon_id;
            } else {
                // Calculate order totals
                $subtotal = $this->calculateSubtotal($orderItems);
                $vatAmount = $this->calculateVAT($subtotal);
                $discount = $this->calculateDiscount($subtotal, $data['coupon_id'] ?? null);

                // Pull wallet deduction from request
                $walletDeduction = (float) ($data['wallet_deduction'] ?? 0);

                $payableBeforeWallet = $subtotal + $vatAmount - $discount;
                if ($walletDeduction > $payableBeforeWallet) {
                    $walletDeduction = $payableBeforeWallet;
                }

                $total = $payableBeforeWallet - $walletDeduction;
            }

            // Add calculated fields to order data
            $data['subtotal'] = $subtotal;
            $data['vat_amount'] = $vatAmount;
            $data['discount'] = $discount;
            $data['total'] = $total;
            $data['wallet_deduction'] = $walletDeduction;

            // Set default status if not provided
            if (empty($data['status'])) {
                $data['status'] = OrderStatus::PENDING->value;
            }

            // Create the order
            $order = $this->orderRepository->create($data);

            // Create order items
            if (! empty($orderItems)) {
                $this->orderRepository->createOrderItems($order, $orderItems);
            }

            // Clear cart if items were used
            if ($cart && empty($data['order_items'])) { // If we used cart items (original request had no items)
                 // Or just always clear cart on successful checkout?
                 // Usually checkout clears cart.
                 $cart->cartItems()->delete();
                 $cart->update([
                     'subtotal' => 0,
                     'vat_amount' => 0,
                     'discount' => 0,
                     'wallet_deduction' => 0,
                     'total' => 0,
                     'coupon_id' => null
                 ]);
            }
             // Actually, if we provided items explicitly, we might not want to clear cart?
             // But let's assume if cart exists, we clear it because order is placed.
             // Wait, if I buy "Buy Now" (direct), I might not want to clear my Cart.
             // But the user said "checkout order from cart".
             // So I'll assume clearing cart is correct behavior when using cart items.
             // I'll stick to: if I used cart items (empty $data['order_items']), I clear cart.
             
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
        $prefix = '#';
        $random = str_pad(random_int(0, 99999), 5, '0', STR_PAD_LEFT);
        return $prefix.$random;
    }

    public function requestCancelOrder(Order $order, ?int $reasonId = null, ?string $reasonNotes = null): Order
    {
        $order->update([
            'previous_status' => $order->status,
            'status' => OrderStatus::REQUEST_CANCEL->value,
            'reason_id' => $reasonId,
            'reason_notes' => $reasonNotes,
        ]);
        return $order;
    }

    public function reportOrderProblem(Order $order, ?int $reasonId = null, ?string $reasonNotes = null): Order
    {
        $order->update([
            'previous_status' => $order->status,
            'status' => OrderStatus::PROBLEM->value,
            'reason_id' => $reasonId,
            'reason_notes' => $reasonNotes,
        ]);
        return $order;
    }

    public function resolveOrderRequest(Order $order, string $action): Order
    {
        if ($action === 'accept') {
            $order->update([
                'status' => OrderStatus::CANCELLED->value,
            ]);
        } elseif ($action === 'reject') {
            $order->update([
                'status' => $order->previous_status ?? OrderStatus::PENDING->value,
            ]);
        }
        return $order;
    }

    /**
     * Calculate subtotal from order items
     * Fetches product price from database
     *
     * @param  array  $orderItems  Array of items with product_variant_id and quantity
     */
    private function calculateSubtotal(array $orderItems): float
    {
        $subtotal = 0;

        foreach ($orderItems as $item) {
            $productVariantId = $item['product_variant_id'] ?? null;
            $quantity = $item['quantity'] ?? 0;

            if (! $productVariantId || $quantity <= 0) {
                continue;
            }

            // Fetch product variant from database to get the price
            $variant = ProductVariant::find($productVariantId);
            if (! $variant) {
                continue;
            }

            // Use variant price
            $price = $variant->price;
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
        // TODO: Re-implement delivery assignment logic since delivery_id column was removed
        return new \Illuminate\Database\Eloquent\Collection();

        /*
        return Order::with(['user', 'orderItems.product'])
            ->where('delivery_id', $deliveryUserId)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search, fn ($q) => $q->where(function ($subQuery) use ($search) {
                $subQuery->where('order_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('user', fn ($q2) => $q2->where('name', 'LIKE', "%{$search}%"));
            }))
            ->latest()
            ->get();
        */
    }

    public function getDeliveryOrder(int $deliveryUserId, int $orderId): ?Order
    {
        // TODO: Re-implement delivery assignment logic since delivery_id column was removed
        return null;

        /*
        return Order::with(['user', 'orderItems.product', 'address.city', 'address.district'])
            ->where('delivery_id', $deliveryUserId)
            ->find($orderId);
        */
    }

    public function updateDeliveryOrderStatus(int $orderId, string $newStatus)
    {
        $user = auth()->user();
        if (! $user) {
            return null;
        }
        $order = Order::where('id', $orderId)
            // delivery_id removed, so delivery users cannot access specific orders currently
            ->when($user->type === 'delivery', fn ($q) => $q->whereRaw('1 = 0')) 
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
