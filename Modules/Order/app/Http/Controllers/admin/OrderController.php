<?php

namespace Modules\Order\App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Modules\Order\App\Http\Requests\Order\StoreRequest;
use Modules\Order\App\Http\Requests\Order\UpdateRequest;
use Modules\Order\Enums\OrderStatus;
use Modules\Order\Models\Order;

class OrderController extends Controller
{
    use HasDataTable;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $status = $request->get('status');

        // Remove status from request to prevent conflict with Searchable trait
        // We will handle status filtering manually in the query callback
        if ($status) {
            $request->query->remove('status');
            $request->request->remove('status');
        }

        return $this->handleDataTableRequest(
            $request,
            Order::class,
            'order::orders.partials.table',
            'items',
            ['user', 'coupon', 'orderItems'], // Eager load relationships
            function ($query) use ($status) {
                if ($status) {
                    if ($status === 'pending') {
                        $query->whereIn('status', [OrderStatus::PENDING->value, OrderStatus::PROCESSING->value]);
                    } elseif ($status === 'ongoing') {
                        $query->whereIn('status', [OrderStatus::PROCESSED->value, OrderStatus::DELIVERING->value, OrderStatus::PROBLEM->value]);
                    } elseif ($status === 'completed') {
                        $query->whereIn('status', [OrderStatus::DELIVERED->value, OrderStatus::CANCELLED->value]);
                    } else {
                        $query->where('status', $status);
                    }
                }

                // Default sort if not specified (HasDataTable handles sort, but we can enforce default)
                // Actually HasDataTable uses request sort, or defaults.
                return $query;
            }
        );
    }

    /**
     * Cancel Requests tab (no query params)
     */
    public function cancelRequests(Request $request)
    {
        $request->query->remove('status');
        $request->request->remove('status');

        return $this->handleDataTableRequest(
            $request,
            Order::class,
            'order::orders.partials.table',
            'items',
            ['user', 'coupon', 'orderItems'],
            function ($query) {
                return $query->where('status', OrderStatus::REQUEST_CANCEL->value);
            }
        );
    }

    /**
     * Reported Problems tab (no query params)
     */
    public function reportedProblems(Request $request)
    {
        $request->query->remove('status');
        $request->request->remove('status');

        return $this->handleDataTableRequest(
            $request,
            Order::class,
            'order::orders.partials.table',
            'items',
            ['user', 'coupon', 'orderItems'],
            function ($query) {
                return $query->where('status', OrderStatus::PROBLEM->value);
            }
        );
    }

    /**
     * change order status.
     */
    public function update(Request $request, $id)
    {
        if (! $request->has('status') || $request->status === null) {
            return response()->json([
                'ok' => false,
                'message' => __('Order Status Required'),
            ], 422);
        }

        if (! OrderStatus::isValid($request->status)) {
            return response()->json([
                'ok' => false,
                'message' => __('Invalid Order Status'),
            ], 422);
        }

        return \Illuminate\Support\Facades\DB::transaction(function () use ($request, $id) {
            $item = Order::lockForUpdate()->find($id);
            if (! $item) {
                return response()->json([
                    'ok' => false,
                    'message' => __('Order Not Found'),
                ], 404);
            }

            // Check if status is already the same to prevent duplicates
            if ($item->status === $request->status) {
                return response()->json([
                    'ok' => true,
                    'message' => __('Order Status Updated Successfully'),
                ]);
            }

            $updateData = ['status' => $request->status];

            if (in_array($request->status, ['delivered', 'completed', 'refunded']) && ! $item->paid_at) {
                $updateData['paid_at'] = now();
            }

            $item->update($updateData);

            // Notify user about status change
            try {
                app(\Modules\Order\App\Services\OrderNotificationService::class)
                    ->notifyOrderStatusChange($item, $request->status);
            } catch (\Throwable $e) {
                \Log::error('Failed to send order status notification: '.$e->getMessage());
            }

            return response()->json([
                'ok' => true,
                'message' => __('Order Status Updated Successfully'),
            ]);
        });
    }

    public function resolveRequest(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:accept,reject',
            'refund_amount' => 'nullable|required_if:action,accept|numeric|min:0',
        ]);

        return \Illuminate\Support\Facades\DB::transaction(function () use ($request, $id) {
            // Lock the order row to prevent race conditions (double submissions)
            $order = Order::lockForUpdate()->findOrFail($id);

            // Check if order is in a valid state for resolution
            if (! in_array($order->status, [OrderStatus::REQUEST_CANCEL->value, OrderStatus::PROBLEM->value])) {
                return response()->json(['message' => __('Invalid order status for resolution')], 400);
            }

            if ($request->action === 'accept' && $request->refund_amount > $order->total) {
                return response()->json(['message' => __('Refund amount cannot be greater than order total')], 422);
            }

            try {
                \Illuminate\Support\Facades\Log::info("OrderController: Resolving request for order $id with action " . $request->action);
                app(\Modules\Order\Services\OrderService::class)->resolveOrderRequest(
                    $order,
                    $request->action,
                    $request->refund_amount
                );
            } catch (\Exception $e) {
                return response()->json(['message' => $e->getMessage()], 400);
            }

            return response()->json([
                'message' => __('Request resolved successfully'),
            ]);
        });
    }

    public function downloadInvoice(Order $order)
    {
        $orderService = app(\Modules\Order\Services\OrderService::class);
        $url = $orderService->generateInvoicePdf($order);

        return redirect($url);
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $item = Order::with([
            'user',
            'coupon',
            'orderItems.product',
            'orderItems.productVariant.variant',
            'statusHistory.user', // Load user who changed status
        ])->findOrFail($id);

        return view('order::orders.show', compact('item'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        return $this->handleDelete($order->id, Order::class);
    }

    /**
     * Bulk destroy orders
     */
    public function bulkDestroy(Request $request)
    {
        return $this->handleBulkDelete($request, Order::class);
    }

    /**
     * Get list of delivery users (for modal dropdown)
     */
    public function deliveryUsers()
    {
        try {
            $users = \App\Models\User::where('type', 'delivery')
                ->select('id', 'name')
                ->where('accept_orders', 1)
                ->get();

            return response()->json([
                'ok' => true,
                'data' => $users,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Assign delivery person to an order
     */
    public function assignDelivery(Request $request, $id)
    {
        try {
            $order = Order::findOrFail($id);
            $deliveryUserId = $request->input('delivery_user_id');

            if (! $deliveryUserId) {
                return response()->json(['success' => false, 'message' => 'يرجى اختيار مندوب التوصيل'], 400);
            }

            $deliveryUser = \App\Models\User::where('id', $deliveryUserId)
                ->where('type', 'delivery')
                ->first();

            if (! $deliveryUser) {
                return response()->json(['success' => false, 'message' => 'مندوب التوصيل غير موجود أو غير صحيح'], 400);
            }

            $order->delivery_id = $deliveryUserId;
            $order->status = OrderStatus::ASSIGNED_TO_DELIVERY;
            $order->save();

            return response()->json([
                'success' => true,
                'message' => 'تم تعيين مندوب التوصيل بنجاح',
                'delivery_id' => $order->delivery_id,
                'status' => $order->status->value,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'حدث خطأ أثناء تعيين مندوب التوصيل: '.$e->getMessage()], 500);
        }
    }

    // /** Show form for creating new order
    // public function create() {...}
    // /** Show form for editing order
    // public function edit($id) {...}
    // /** Store new order
    // public function store(StoreRequest $request) {...}
    // /** Update order
    // public function update(UpdateRequest $request, $id) {...}
}
