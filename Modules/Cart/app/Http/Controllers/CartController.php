<?php

namespace Modules\Cart\App\Http\Controllers;

use App\Facades\Responder;
use App\Http\Controllers\Controller;
use Modules\Cart\App\Http\Requests\ApplyCouponRequest;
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
        $cart = $this->cartService->getCartWithRelations(auth('sanctum')->id());


        return Responder::success([
            new CartResource($cart)
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCartRequest $request)
    {
        $cart = $this->cartService->addItemToCart(
            auth('sanctum')->id(),
            $request->product_id,
            $request->quantity
        );

        return Responder::success(new CartResource($cart));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCartRequest $request, $id)
    {
        $cart = $this->cartService->updateCartItem(
            auth('sanctum')->id(),
            $id,
            $request->quantity
        );

        return Responder::success(
            $cart ? new CartResource($cart) : null,
            code: $cart ? 200 : 404,
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $cart = $this->cartService->removeItemFromCart(
            auth('sanctum')->id(),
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
                auth('sanctum')->id(),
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
        $cart = $this->cartService->removeCoupon(auth('sanctum')->id());

        return Responder::success(new CartResource($cart));
    }
}




