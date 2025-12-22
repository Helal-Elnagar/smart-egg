<?php

namespace Modules\Cart\App\Http\Controllers;

use App\Facades\Responder;
use App\Http\Controllers\Controller;
use Modules\Cart\App\Http\Requests\ApplyCouponRequest;
use Modules\Cart\App\Http\Requests\ApplyWalletDeductionRequest;
use Modules\Cart\App\Http\Requests\StoreCartRequest;
use Modules\Cart\App\Http\Requests\UpdateCartRequest;
use Modules\Cart\Services\CartService;
use Modules\Cart\Transformers\CartResource;

class CartController extends Controller
{
    public function __construct(
        private CartService $cartService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cart = $this->cartService->getCartWithRelations(auth('sanctum')->user());

        if (! $cart) {
            return Responder::success([], __('apis.success'));
        }

        return Responder::success([
            new CartResource($cart),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCartRequest $request)
    {
        $cart = $this->cartService->addItemToCart(
            auth('sanctum')->user(),
            $request->product_variant_id,
            $request->quantity
        );

        return Responder::success(new CartResource($cart));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCartRequest $request, $id)
    {
        try {
            $user = auth('sanctum')->user();
            $cart = $this->cartService->getUserCart($user);

            $cart = $this->cartService->updateItemInCart(
                $user,
                $cart->id,
                $id,
                $request->quantity
            );

            return Responder::success(
                new CartResource($cart),
                __('cart.item_updated', [
                    'variant_id' => $id,
                    'quantity' => $request->quantity,
                    'total' => $cart->total,
                    'count' => $cart->cartItems->sum('quantity')
                ])
            );
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return Responder::error(__('cart.not_found') ?? 'Cart not found', 404);
        } catch (\Exception $e) {
            return Responder::error($e->getMessage(), 400);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $cart = $this->cartService->removeItemFromCart(
            auth('sanctum')->user(),
            $id
        );

        return Responder::success(
            $cart ? new CartResource($cart) : null,
            code: $cart ? 200 : 404,
        );
    }

    /**
     * Apply coupon to cart
     */
    public function applyCoupon(ApplyCouponRequest $request)
    {
        try {
            $cart = $this->cartService->applyCoupon(
                auth('sanctum')->user(),
                $request->coupon_code
            );

            return Responder::success(
                new CartResource($cart)
            );
        } catch (\Exception $e) {
            return Responder::error($e->getMessage());
        }
    }

    /**
     * Remove coupon from cart
     */
    public function removeCoupon()
    {
        $cart = $this->cartService->removeCoupon(auth('sanctum')->user());

        return Responder::success(new CartResource($cart));
    }

    /**
     * Apply wallet deduction
     */
    public function applyWalletDeduction(ApplyWalletDeductionRequest $request)
    {
        try {
            $cart = $this->cartService->applyWalletDeduction(
                auth('sanctum')->user(),
                $request->amount
            );

            return Responder::success(new CartResource($cart));
        } catch (\Exception $e) {
            return Responder::error($e->getMessage());
        }
    }

    /**
     * Remove wallet deduction
     */
    public function removeWalletDeduction()
    {
        $cart = $this->cartService->removeWalletDeduction(auth('sanctum')->user());

        return Responder::success(new CartResource($cart));
    }
}
