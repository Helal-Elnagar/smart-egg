<?php

namespace Modules\Cart\Services;

use App\Models\User;
use Modules\Cart\Models\Cart;
use Modules\Cart\Models\CartItem;
use Modules\Coupon\Models\Coupon;
use Modules\Product\Models\Product;
use Modules\Wallet\Models\Wallet;

class CartService
{
    /**
     * Get or create cart for user
     */
    public function getOrCreateCart(int $userId): Cart
    {
        return Cart::firstOrCreate(
            ['user_id' => $userId],
            [
                'subtotal' => 0,
                'discount' => 0,
                'vat_amount' => 0,
                'total' => 0,
            ]
        );
    }

    /**
     * Get user's cart
     */
    public function getUserCart(int $userId): Cart
    {
        return Cart::where('user_id', $userId)->firstOrFail();
    }

    /**
     * Find cart item belonging to user
     */
    public function findUserCartItem(int $userId, int $itemId)
    {
        return CartItem::whereHas('cart', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->find($itemId);
    }

    /**
     * Add product to cart
     */
    public function addItemToCart(int $userId, int $productId, int $quantity): Cart
    {
        $cart = $this->getOrCreateCart($userId);
        $product = Product::findOrFail($productId);

        // Check if item already exists in cart
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            // Update existing item quantity
            $this->updateCartItemQuantity($cartItem, $cartItem->quantity + $quantity, $product->base_price);
        } else {
            // Create new cart item
            $this->createCartItem($cart, $product, $quantity);
        }

        return $cart->fresh(['cartItems.product', 'coupon']);
    }

    /**
     * Update cart item quantity
     */
    public function updateCartItem(int $userId, int $itemId, int $quantity)
    {
        $cartItem = $this->findUserCartItem($userId, $itemId);

        if (! $cartItem) {
            return null;
        }

        $this->updateCartItemQuantity($cartItem, $quantity, $cartItem->price);

        return $cartItem->cart->fresh(['cartItems.product', 'coupon']);
    }

    /**
     * Remove item from cart
     */
    public function removeItemFromCart(int $userId, int $itemId)
    {
        $cartItem = $this->findUserCartItem($userId, $itemId);

        if (! $cartItem) {
            return null;
        }

        $cart = $cartItem->cart;

        $cartItem->delete();
        $this->recalculateCartTotals($cart);

        return $cartItem->cart->fresh(['cartItems.product', 'coupon']);
    }

    /**
     * Apply coupon to cart
     */
    public function applyCoupon(int $userId, string $couponCode): Cart
    {
        $cart = $this->getOrCreateCart($userId);
        $coupon = Coupon::where('code', $couponCode)->firstOrFail();

        // Validate coupon
        if (! $coupon->isValid()) {
            throw new \Exception('Coupon is not valid or has expired');
        }

        // Ensure cart has latest totals before checking minimum purchase
        $this->recalculateCartTotals($cart);
        $cart->refresh();

        // Check minimum purchase requirement if exists
        if ($coupon->min_purchase && $cart->subtotal < $coupon->min_purchase) {
            throw new \Exception('Cart total does not meet minimum purchase requirement for this coupon');
        }

        $cart->coupon_id = $coupon->id;
        $cart->save();

        $this->recalculateCartTotals($cart);

        return $cart->fresh(['cartItems.product', 'coupon']);
    }

    /**
     * Remove coupon from cart
     */
    public function removeCoupon(int $userId): Cart
    {
        $cart = $this->getUserCart($userId);

        $cart->coupon_id = null;
        $cart->save();

        $this->recalculateCartTotals($cart);

        return $cart->fresh(['cartItems.product', 'coupon']);
    }

    /**
     * Create a new cart item
     */
    private function createCartItem(Cart $cart, Product $product, int $quantity): CartItem
    {
        $price = $this->calculateItemPrice($product);
        $total = $price * $quantity;

        $cartItem = CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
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
     */
    private function calculateItemPrice(Product $product): float
    {
        $basePrice = $product->base_price;

        // Apply product discount if exists
        if ($product->discount_percentage && $product->discount_percentage > 0) {
            $discountAmount = ($basePrice * $product->discount_percentage) / 100;

            return $basePrice - $discountAmount;
        }

        return $basePrice;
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

        // Calculate VAT (on subtotal before discount, or after discount - adjust as per business rules)
        $vatAmount = $this->calculateVAT($subtotal);
        $cart->vat_amount = $vatAmount;

        // Calculate final total minus wallet deduction
        $walletDeduction = (float) ($cart->wallet_deduction ?? 0);
        $payable = $subtotal - $discount + $vatAmount;
        if ($walletDeduction > $payable) {
            $walletDeduction = $payable;
        }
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
     * @param  float  $vatRate  VAT rate (default 15%)
     */
    private function calculateVAT(float $amount, float $vatRate = 0.15): float
    {
        return $amount * $vatRate;
    }

    /**
     * Get cart with all relationships loaded
     */
    public function getCartWithRelations(int $userId): Cart
    {
        $cart = $this->getOrCreateCart($userId);

        return $cart->load(['cartItems.product', 'coupon']);
    }

    /**
     * Clear cart (remove all items)
     */
    public function clearCart(int $userId): Cart
    {
        $cart = $this->getUserCart($userId);

        $cart->cartItems()->delete();
        $cart->coupon_id = null;
        $cart->wallet_deduction = 0;

        $this->recalculateCartTotals($cart);

        return $cart->fresh(['cartItems.product', 'coupon']);
    }

    /**
     * Get cart summary
     */
    public function getCartSummary(int $userId): array
    {
        $cart = $this->getCartWithRelations($userId);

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
    public function applyWalletDeduction(int $userId, float $amount): Cart
    {
        $cart = $this->getOrCreateCart($userId);

        if ($amount <= 0) {
            $cart->wallet_deduction = 0;
            $this->recalculateCartTotals($cart);

            return $cart->fresh(['cartItems.product', 'coupon']);
        }

        $wallet = Wallet::query()
            ->where('walletable_type', User::class)
            ->where('walletable_id', $userId)
            ->first();

        $available = (float) ($wallet?->balance ?? 0);

        $this->recalculateCartTotals($cart);
        $payable = (float) ($cart->subtotal - $cart->discount + $cart->vat_amount);

        $maxDeductible = max(0.0, min($available, $payable));
        $cart->wallet_deduction = min($amount, $maxDeductible);
        $this->recalculateCartTotals($cart);

        return $cart->fresh(['cartItems.product', 'coupon']);
    }

    /**
     * Remove wallet deduction from the user's cart
     */
    public function removeWalletDeduction(int $userId): Cart
    {
        $cart = $this->getOrCreateCart($userId);
        $cart->wallet_deduction = 0;
        $this->recalculateCartTotals($cart);

        return $cart->fresh(['cartItems.product', 'coupon']);
    }
}
