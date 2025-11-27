<?php

namespace Modules\Order\App\Http\Controllers\api\Client;

use App\Http\Controllers\Controller;
use App\Services\Responder;
use Modules\Order\App\Http\Requests\Order\CreateOrderRequest;
use Modules\Order\App\Http\Resources\OrderDetailsResource;
use Modules\Order\App\Http\Resources\OrderResource;
use Modules\Order\Services\OrderService;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(
        OrderService $orderService,
    ) {
        $this->orderService = $orderService;
    }

    public function getOrders()
    {
        $user = auth()->user();
        $filters = [
            'sort_by' => request('sort_by', 'latest'),
        ];

        $orders = $this->orderService->getUserOrders($user, $filters);

        return Responder::success(OrderResource::collection($orders));
    }

    /**
     * Get order details (non-refundable orders only)
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getOrder($id)
    {
        $user = auth()->user();
        $order = $this->orderService->getUserOrder($user, $id);

        if (! $order) {
            return Responder::error(__('apis.order_not_found'), [], 404);
        }

        return Responder::success(new OrderDetailsResource($order));
    }

    /**
     * Create a new order
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function createOrder(CreateOrderRequest $request)
    {
        try {
            $user = auth()->user();

            // Create order using the service layer
            $order = $this->orderService->createOrder($user, $request->validated());

            // Return success response with created order
            return Responder::success([
                'message' => __('apis.order_created'),
                'order' => new OrderDetailsResource($order),
            ]);
        } catch (\Exception $e) {
            return Responder::error($e->getMessage(), [], 422);
        }
    }
}
