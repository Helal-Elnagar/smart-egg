<?php

namespace Modules\Order\Observers;

use Modules\Order\Models\Order;
use Modules\Order\Models\OrderStatusHistory;
use Illuminate\Support\Facades\Auth;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        $this->logStatus($order);
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        if ($order->isDirty('status')) {
            $this->logStatus($order);
        }
    }

    /**
     * Log the order status change.
     */
    protected function logStatus(Order $order): void
    {
        $userId = null;
        $userType = null;

        if (Auth::check()) {
            $userId = Auth::id();
            $userType = get_class(Auth::user());
        }

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => $order->status,
            'user_id' => $userId,
            'user_type' => $userType,
        ]);
    }
}
