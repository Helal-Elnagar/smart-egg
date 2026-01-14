<?php

namespace Modules\Cart\Services;

use App\Models\User;
use Modules\Cart\Models\Cart;
use Modules\Cart\Models\CartItem;
use Modules\Coupon\Models\Coupon;
use Modules\Order\Models\Order;
use Modules\Product\Models\Product;
use Modules\Product\Models\ProductVariant;
use Modules\Wallet\Models\Wallet;

class CartService
{
    /**
     * Get or create cart for user
     */
    public function getOrCreateCart($user): Cart
    {
        return Cart::firstOrCreate(
            [
                'user_id' => $user->id,
                'user_type' => get_class($user),
            ],
            [
                'subtotal' => 0,
                'discount' => 0,
                'vat_amount' => 0,
                'delivery_fee' => (float) setting('fees_fixed_shipping_fee', 0),
                'total' => 0,
            ]
        );
    }

    /**
     * Get cart with all relationships loaded
     * Returns null if cart doesn't exist
     */
    public function getCartWithRelations($user): ?Cart
    {
        if (! $user) {
            return null;
        }

        $cart = Cart::where('user_id', $user->id)
            ->where('user_type', get_class($user))
            ->first();

        if (! $cart) {
            return null;
        }

        // Keep delivery fee and totals in sync with settings
        $this->recalculateCartTotals($cart);

        return $cart->load(['cartItems.product', 'cartItems.productVariant.variant', 'cartItems.productVariant.product', 'coupon', 'user.addresses']);
    }

    /**
     * Get user's cart
     */
    public function getUserCart($user): Cart
    {
        return Cart::where('user_id', $user->id)
            ->where('user_type', get_class($user))
            ->firstOrFail();
    }

    /**
     * Find cart item belonging to user
     */
    public function findUserCartItem($user, int $itemId)
    {
        return CartItem::whereHas('cart', function ($query) use ($user) {
            $query->where('user_id', $user->id)
                ->where('user_type', get_class($user));
        })->find($itemId);
    }

    /**
     * Add product to cart
     * Modified to use product_variant_id
     */
    public function addItemToCart($user, int $productVariantId, int $quantity): Cart
    {
        $cart = $this->getOrCreateCart($user);
        $variant = ProductVariant::with('product')->findOrFail($productVariantId);
        $product = $variant->product;

        // Check if item already exists in cart
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_variant_id', $variant->id)
            ->first();

        if ($cartItem) {
            // Update existing item quantity
            $this->updateCartItemQuantity($cartItem, $cartItem->quantity + $quantity, $variant->price);
        } else {
            // Create new cart item
            $this->createCartItem($cart, $product, $variant, $quantity);
        }

        return $cart->fresh(['cartItems.product', 'cartItems.productVariant', 'coupon']);
    }

    /**
     * Update item in cart by variant ID
     */
    public function updateItemInCart($user, int $cartId, int $productVariantId, int $quantity): Cart
    {
        $cart = Cart::where('id', $cartId)
            ->where('user_id', $user->id)
            ->where('user_type', get_class($user))
            ->firstOrFail();

        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_variant_id', $productVariantId)
            ->first();

        if (! $cartItem) {
            throw new \Exception(__('cart.item_not_found'));
        }

        $this->updateCartItemQuantity($cartItem, $quantity, $cartItem->price);

        return $cart->fresh(['cartItems.product', 'cartItems.productVariant', 'coupon']);
    }

    /**
     * Update cart item quantity
     */
    public function updateCartItem($user, int $itemId, int $quantity)
    {
        $cartItem = $this->findUserCartItem($user, $itemId);

        if (! $cartItem) {
            return null;
        }

        $this->updateCartItemQuantity($cartItem, $quantity, $cartItem->price);

        return $cartItem->cart->fresh(['cartItems.product', 'coupon']);
    }

    /**
     * Remove item from cart
     */
    public function removeItemFromCart($user, int $productVariantId)
    {
        // Finding item by variant ID in user's cart
        $cart = $this->getUserCart($user);

        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_variant_id', $productVariantId)
            ->first();

        if (! $cartItem) {
            return null;
        }

        $cartItem->delete();
        $this->recalculateCartTotals($cart);

        return $cart->fresh(['cartItems.product', 'cartItems.productVariant', 'coupon']);
    }

    /**
     * Apply coupon to cart
     */
    public function applyCoupon($user, string $couponCode): Cart
    {
        $cart = $this->getOrCreateCart($user);
        $coupon = Coupon::where('code', $couponCode)->firstOrFail();

        if (! $coupon->isValid()) {
            throw new \Exception(__('cart.coupon_invalid'));
        }

        $alreadyUsed = Order::where('user_id', $user->id)
            ->where('coupon_id', $coupon->id)
            ->whereNotNull('paid_at')
            ->exists();

        if ($alreadyUsed) {
            throw new \Exception(__('cart.coupon_used_before'));
        }

        $this->recalculateCartTotals($cart);
        $cart->refresh();

        if ($coupon->min_purchase && $cart->subtotal < $coupon->min_purchase) {
            throw new \Exception(__('cart.coupon_min_purchase_not_met'));
        }

        $cart->coupon_id = $coupon->id;
        $cart->save();

        $this->recalculateCartTotals($cart);

        return $cart->fresh(['cartItems.product', 'coupon']);
    }

    /**
     * Remove coupon from cart
     */
    public function removeCoupon($user): Cart
    {
        $cart = $this->getUserCart($user);

        $cart->coupon_id = null;
        $cart->save();

        $this->recalculateCartTotals($cart);

        return $this->getCartWithRelations($user);
    }

    /**
     * Create a new cart item
     */
    private function createCartItem(Cart $cart, Product $product, ProductVariant $variant, int $quantity): CartItem
    {
        // Use variant price
        $price = $variant->price;
        $total = $price * $quantity;

        $cartItem = CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => $quantity,
            'price' => $price,
            'total' => $total,
        ]);

        $this->recalculateCartTotals($cart);

        return $cartItem;
    }

    /**
     * Update cart item quantity and price
     */
    private function updateCartItemQuantity(CartItem $cartItem, int $quantity, float $price): void
    {
        $cartItem->quantity = $quantity;
        $cartItem->price = $price;
        $cartItem->total = $price * $quantity;
        $cartItem->save();

        $this->recalculateCartTotals($cartItem->cart);
    }

    /**
     * Calculate item price (considering product discounts)
     * NOTE: Logic moved to variant price usage, keeping this for reference or complex discount logic
     */
    private function calculateItemPrice(Product $product): float
    {
        // ... (Logic might be obsolete if using variant price directly, but kept for safety if variants inherit discounts)
        // For now, variants have their own price.
        return $product->base_price;
    }

    /**
     * Recalculate cart totals (subtotal, discount, VAT, total)
     */
    public function recalculateCartTotals(Cart $cart): void
    {
        // Reload cart items to ensure we have latest data
        $cart->load('cartItems');

        // Calculate subtotal from all items
        $subtotal = $cart->cartItems->sum('total');
        $cart->subtotal = $subtotal;

        // Calculate discount from coupon if exists
        $discount = $this->calculateCartDiscount($cart, $subtotal);
        $cart->discount = $discount;

        // Calculate VAT
        $vatAmount = $this->calculateVAT($subtotal); // VAT on subtotal before discount
        $cart->vat_amount = $vatAmount;

        // Delivery fee from settings
        $deliveryFee = (float) setting('fees_fixed_shipping_fee', 0);
        $cart->delivery_fee = $deliveryFee;

        // Calculate final total minus wallet deduction
        $payable = $subtotal - $discount + $vatAmount + $deliveryFee;

        // Re-validate wallet deduction
        $walletDeduction = (float) ($cart->wallet_deduction ?? 0);
        if ($walletDeduction > $payable) {
            $walletDeduction = $payable;
        }

        $cart->wallet_deduction = $walletDeduction;
        $cart->total = $payable - $walletDeduction;
        $cart->save();
    }

    /**
     * Calculate cart discount from coupon
     */
    private function calculateCartDiscount(Cart $cart, float $subtotal): float
    {
        if (! $cart->coupon_id) {
            return 0;
        }

        $cart->load('coupon');

        if (! $cart->coupon) {
            return 0;
        }

        return $cart->coupon->calculateDiscount($subtotal);
    }

    /**
     * Calculate VAT amount
     *
     * @param  float  $amount  Amount to calculate VAT on
     */
    private function calculateVAT(float $amount): float
    {
        $vatPercent = (float) setting('fees_vat_percent', 15);
        $vatRate = $vatPercent / 100;

        return round($amount * $vatRate, 2);
    }

    /**
     * Get cart with all relationships loaded
     * REMOVED DUPLICATE METHOD
     */
    // public function getCartWithRelations(int $userId): Cart
    // {
    //     $cart = $this->getOrCreateCart($userId);
    //     return $cart->load(['cartItems.product', 'cartItems.productVariant.variant', 'coupon']);
    // }

    /**
     * Clear cart (remove all items)
     */
    public function clearCart($user): Cart
    {
        $cart = $this->getUserCart($user);

        $cart->cartItems()->delete();
        $cart->coupon_id = null;
        $cart->wallet_deduction = 0;

        $this->recalculateCartTotals($cart);

        return $cart->fresh(['cartItems.product', 'coupon']);
    }

    /**
     * Get cart summary
     */
    public function getCartSummary($user): array
    {
        $cart = $this->getCartWithRelations($user);

        return [
            'items_count' => $cart->cartItems->count(),
            'subtotal' => (float) $cart->subtotal,
            'discount' => (float) $cart->discount,
            'vat_amount' => (float) $cart->vat_amount,
            'wallet_deduction' => (float) ($cart->wallet_deduction ?? 0),
            'total' => (float) $cart->total,
            'has_coupon' => ! is_null($cart->coupon_id),
            'coupon_code' => $cart->coupon?->code,
        ];
    }

    /**
     * Apply wallet deduction to the user's cart total
     */
    public function applyWalletDeduction($user, float $amount): Cart
    {
        $userId = $user instanceof \App\Models\User ? $user->id : $user;

        $cart = $this->getOrCreateCart($user);

        if ($amount <= 0) {
            $cart->wallet_deduction = 0;
            $this->recalculateCartTotals($cart);

            return $cart->fresh(['cartItems.product', 'coupon']);
        }

        $wallet = Wallet::firstOrCreate(
            [
                'walletable_type' => get_class($user),
                'walletable_id' => $user->id,
            ],
            [
                'balance' => 0,
            ]
        );

        $available = (float) $wallet->balance;

        if ($amount > $available) {
            throw new \Exception(__('Insufficient wallet balance'));
        }

        $this->recalculateCartTotals($cart);
        $payable = (float) ($cart->subtotal - $cart->discount + $cart->vat_amount + ($cart->delivery_fee ?? 0));

        $maxDeductible = max(0.0, min($available, $payable));
        $deduction = min($amount, $maxDeductible);
        $cart->wallet_deduction = $deduction;
        $this->recalculateCartTotals($cart);

        if ($deduction > 0) {
            $walletService = app(\Modules\Wallet\Services\WalletService::class);
            $balanceBefore = $wallet->balance;
            $balanceAfter = $balanceBefore - $deduction;

            $walletService->generateTransaction(
                $user,
                $deduction,
                \Modules\Wallet\Enums\TransactionType::WITHDRAWAL,
                \Modules\Wallet\Enums\TransactionStatus::COMPLETED,
                $balanceBefore,
                $balanceAfter,
                'pay order'
            );

            $wallet->balance = $balanceAfter;
            $wallet->save();
        }

        return $cart->fresh(['cartItems.product', 'coupon']);
    }

    /**
     * Remove wallet deduction from the user's cart
     */
    public function removeWalletDeduction($user): Cart
    {
        $cart = $this->getOrCreateCart($user);

        if ($cart->wallet_deduction > 0) {
            $wallet = Wallet::firstOrCreate(
                [
                    'walletable_type' => get_class($user),
                    'walletable_id' => $user->id,
                ],
                [
                    'balance' => 0,
                ]
            );

            $wallet->balance += $cart->wallet_deduction;
            $wallet->save();

            $walletService = app(\Modules\Wallet\Services\WalletService::class);
            $walletService->deleteLatestTransaction(
                $user,
                $cart->wallet_deduction,
                \Modules\Wallet\Enums\TransactionType::WITHDRAWAL,
                'pay order'
            );
        }

        $cart->wallet_deduction = 0;
        $this->recalculateCartTotals($cart);

        return $cart->fresh(['cartItems.product', 'coupon']);
    }
}
