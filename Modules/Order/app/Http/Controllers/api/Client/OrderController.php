<?php

namespace Modules\Order\App\Http\Controllers\api\Client;

use App\Http\Controllers\Controller;
use App\Services\Responder;
use Illuminate\Http\Request;
use Modules\Order\App\Http\Requests\Order\CreateOrderRequest;
use Modules\Order\App\Http\Resources\OrderDetailsResource;
use Modules\Order\App\Http\Resources\OrderResource;
use Modules\Order\Services\OrderService;

use Modules\Dashboard\Enums\ReasonType;
use Illuminate\Validation\Rule;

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
            'status' => request('status'),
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

    /**
     * Reorder previous order items
     *
     * POST /api/orders/reorder
     * Body: { "order_id": int }
     */
    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'order_id' => ['required', 'integer', 'exists:orders,id'],
        ], [], [
            'order_id' => __('Order Number'),
        ]);
        
        $user = auth()->user();
        $previousOrder = $this->orderService->getUserOrder($user, (int) $validated['order_id']);
        if (! $previousOrder) {
            return Responder::error(__('apis.order_not_found'), [], 404);
        }

        if ($previousOrder->orderItems->isEmpty()) {
            return Responder::error(__('Previous order has no items'), [], 422);
        }

        // Build order items from previous order
        $items = [];
        $unavailable = [];
        $priceChanges = [];

        foreach ($previousOrder->orderItems as $item) {
            $variant = $item->productVariant()->with('product')->first();
            if (! $variant || ! $variant->is_active || ! $variant->is_available || ! $variant->product?->is_active) {
                $unavailable[] = [
                    'product_variant_id' => $item->product_variant_id,
                    'product_id' => $item->product_id,
                    'reason' => 'unavailable_or_inactive',
                ];
                continue;
            }

            if ((float) $variant->price !== (float) $item->price) {
                $priceChanges[] = [
                    'product_variant_id' => $item->product_variant_id,
                    'old_price' => (float) $item->price,
                    'new_price' => (float) $variant->price,
                ];
            }

            $items[] = [
                'product_variant_id' => $item->product_variant_id,
                'quantity' => $item->quantity,
            ];
        }

        if (! empty($unavailable)) {
            return Responder::error(__('Some products are unavailable'), [
                'unavailable_items' => $unavailable,
            ], 422);
        }

        // Prepare data using previous payment method and address
        $data = [
            'payment_method_id' => $previousOrder->payment_method_id ?? 1,
            'address_id' => $previousOrder->address_id,
            'order_items' => $items,
            'status' => \Modules\Order\Enums\OrderStatus::PENDING->value,
        ];

        try {
            $newOrder = $this->orderService->createOrder($user, $data);
        } catch (\Exception $e) {
            return Responder::error($e->getMessage(), [], 422);
        }

        return Responder::success([
            'message' => __('apis.order_created'),
            'order' => new OrderDetailsResource($newOrder),
            'warnings' => empty($priceChanges) ? [] : ['price_changes' => $priceChanges],
        ]);
    }

    public function requestCancel(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'reason_id' => [
                'nullable',
                'exists:reasons,id',
                'required_without:reason_notes',
                Rule::exists('reasons', 'id')->where(function ($query) {
                    return $query->where('type', ReasonType::CANCEL->value);
                }),
            ],
            'reason_notes' => 'nullable|string|required_without:reason_id',
        ], [
            'reason_id.required_without' => __('validation.reason_required'),
            'reason_notes.required_without' => __('validation.reason_required'),
            'reason_id.exists' => __('Invalid reason selected'),
        ]);

        $user = auth()->user();
        $order = $this->orderService->getUserOrder($user, $request->order_id);

        if (! $order) {
            return Responder::error(__('apis.order_not_found'), [], 404);
        }

        if ($order->status === \Modules\Order\Enums\OrderStatus::CANCELLED->value || 
            $order->status === \Modules\Order\Enums\OrderStatus::DELIVERED->value || 
            $order->status === \Modules\Order\Enums\OrderStatus::PROBLEM->value) {
            return Responder::error(__('Cannot cancel order in current status'), [], 400);
        }

        $order = $this->orderService->requestCancelOrder($order, $request->reason_id, $request->reason_notes);

        return Responder::success([], __('Request sent successfully'),
        );
    }

    public function reportProblem(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'reason_id' => [
                'nullable',
                'exists:reasons,id',
                'required_without:reason_notes',
                Rule::exists('reasons', 'id')->where(function ($query) {
                    return $query->where('type', ReasonType::PROBLEM->value);
                }),
            ],
            'reason_notes' => 'nullable|string|required_without:reason_id',
        ], [
            'reason_id.required_without' => __('validation.reason_required'),
            'reason_notes.required_without' => __('validation.reason_required'),
            'reason_id.exists' => __('Invalid reason selected'),
        ]);

        $user = auth()->user();
        $order = $this->orderService->getUserOrder($user, $request->order_id);

        if (! $order) {
            return Responder::error(__('apis.order_not_found'), [], 404);
        }

        if ($order->status === \Modules\Order\Enums\OrderStatus::CANCELLED->value || 
            $order->status === \Modules\Order\Enums\OrderStatus::REQUEST_CANCEL->value) {
            return Responder::error(__('Cannot report problem in current status'), [], 400);
        }

        $order = $this->orderService->reportOrderProblem($order, $request->reason_id, $request->reason_notes);

        return Responder::success([],__('Problem reported successfully'));
    }

    public function rate(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'rate' => 'required|integer|min:1|max:5',
            'notes' => 'nullable|string',
        ], [], [
            'order_id' => __('Order Number'),
            'rate' => __('Rating'),
        ]);

        try {
            $user = auth()->user();
            $this->orderService->rateOrder($user, $request->order_id, $request->rate, $request->notes);
            
            $order = $this->orderService->getUserOrder($user, $request->order_id);
            $order->load('rate');

            return Responder::success(new OrderDetailsResource($order), __('apis.order_rated_successfully'));
        } catch (\Exception $e) {
            return Responder::error($e->getMessage(), [], 400);
        }
    }

    public function downloadInvoice($id)
    {
        $user = auth()->user();
        $order = $this->orderService->getUserOrder($user, $id);

        if (! $order) {
            return Responder::error(__('apis.order_not_found'), [], 404);
        }

        try {
            $url = $this->orderService->generateInvoicePdf($order);

            return Responder::success(['invoice_url' => $url]);
        } catch (\Exception $e) {
            return Responder::error(__('Failed to generate invoice: ').$e->getMessage(), [], 500);
        }
    }
}
