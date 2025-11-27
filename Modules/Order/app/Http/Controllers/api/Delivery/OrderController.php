<?php

namespace Modules\Order\App\Http\Controllers\api\Delivery;

use App\Facades\Responder;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Order\App\Http\Requests\Order\UpdateOrderStatusRequest;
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

    /**
     * Get delivery person's orders
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        if ($user->type !== 'delivery') {
            return Responder::error(__('apis.must_be_delivery'), 403);
        }

        $orders = $this->orderService->getDeliveryOrders(
            $user->id,
            $request->get('status'),
            $request->get('search')
        );

        return Responder::success(OrderResource::collection($orders));
    }

    public function show($id)
    {
        $user = auth()->user();
        if ($user->type !== 'delivery') {
            return Responder::error(__('apis.must_be_delivery'), 403);
        }
        $order = $this->orderService->getDeliveryOrder($user->id, $id);
        if (! $order) {
            return Responder::error(__('apis.order_not_found'), 404);
        }

        return Responder::success(new OrderDetailsResource($order));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, $id)
    {
        $user = auth()->user();
        if ($user->type !== 'delivery') {
            return Responder::error(__('apis.must_be_delivery'), 403);
        }
        try {
            $validated = $request->validated();
            $order = $this->orderService->updateDeliveryOrderStatus($id, $validated['status']);
        } catch (\Exception $e) {
            return Responder::error($e->getMessage(), 422);
        }
        if ($order === null) {
            return Responder::error(__('apis.order_not_found'), 404);
        }
        if ($order === false) {
            return Responder::error(__('apis.invalid_status_update'), 422);
        }

        return Responder::success([
            'message' => __('apis.order_status_updated'),
            'order' => new OrderResource($order),
        ]);
    }

    public function switchAcceptOrders()
    {
        $user = auth()->user();
        if (! $user || $user->type !== 'delivery') {
            return Responder::error(__('apis.must_be_delivery'), 403);
        }
        $user->update(['accept_orders' => ! $user->accept_orders]);

        return Responder::success(['accept_orders' => (bool) $user->refresh()->accept_orders], ['message' => __('apis.updated')]);
    }
}
