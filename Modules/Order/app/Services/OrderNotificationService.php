<?php

namespace Modules\Order\App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Modules\Admin\Models\Admin;
use Modules\Notification\Notifications\PushNotificationMessage;
use Modules\Order\Models\Order;
use Modules\Organiztion\App\Models\Organization;
use Modules\Stores\App\Models\Store;
use Modules\Supplier\App\Models\Supplier;

class OrderNotificationService
{
    /**
     * Send notification to all active admins.
     */
    protected function notifyAdmins(string $titleKey, string $messageKey, array $replacements = [], string $type = 'general', array $additionalData = []): void
    {
        try {
            $admins = Admin::where('is_active', true)->get();

            if ($admins->isEmpty()) {
                return;
            }

            $titleEn = __($titleKey, $replacements, 'en');
            $titleAr = __($titleKey, $replacements, 'ar');
            $messageEn = __($messageKey, $replacements, 'en');
            $messageAr = __($messageKey, $replacements, 'ar');

            Notification::send($admins, new PushNotificationMessage(
                titleAr: $titleAr,
                titleEn: $titleEn,
                messageAr: $messageAr,
                messageEn: $messageEn,
                type: $type,
                additionalData: $additionalData
            ));
        } catch (\Exception $e) {
            Log::error("Failed to send admin notification: {$e->getMessage()}", [
                'type' => $type,
                'data' => $additionalData,
            ]);
        }
    }

    public function notifyNewOrder(Order $order): void
    {
        $this->notifyAdmins(
            'notifications.new_order_title',
            'notifications.new_order_message',
            ['order_id' => $order->id],
            'new_order',
            ['id' => $order->id]
        );
    }

    public function notifyOrderCancellation(Order $order): void
    {
        $this->notifyAdmins(
            'notifications.order_cancellation_title',
            'notifications.order_cancellation_message',
            ['order_id' => $order->id],
            'cancel_order',
            ['id' => $order->id]
        );
    }

    public function notifyOrderReport(Order $order): void
    {
        $this->notifyAdmins(
            'notifications.order_report_title',
            'notifications.order_report_message',
            ['order_id' => $order->id],
            'report_order',
            ['id' => $order->id]
        );
    }

    public function notifyNewSupplier(Supplier $supplier): void
    {
        $this->notifyAdmins(
            'notifications.new_supplier_title',
            'notifications.new_supplier_message',
            ['name' => $supplier->name ?? 'Unknown'],
            'new_supplier',
            ['id' => $supplier->id]
        );
    }

    public function notifyNewOrganization(Organization $organization): void
    {
        $this->notifyAdmins(
            'notifications.new_organization_title',
            'notifications.new_organization_message',
            ['name' => $organization->establishment_name ?? $organization->full_name ?? 'Unknown'],
            'new_organization',
            ['id' => $organization->id]
        );
    }

    public function notifyNewStore(Store $store): void
    {
        $this->notifyAdmins(
            'notifications.new_store_title',
            'notifications.new_store_message',
            ['name' => $store->full_name ?? 'Unknown'],
            'new_store',
            ['id' => $store->id]
        );
    }

    public function notifyOrderStatusChange(Order $order, string $newStatus): void
    {
        $user = $order->user;
        if (! $user) {
            return;
        }

        $titleKey = 'notifications.order_status_update_title';
        $messageKey = 'notifications.order_status_update_message';

        // Resolve status label
        $statusEn = __('notifications.status_'.$newStatus, [], 'en');
        $statusAr = __('notifications.status_'.$newStatus, [], 'ar');

        // Resolve title
        $titleEn = __($titleKey, [], 'en');
        $titleAr = __($titleKey, [], 'ar');

        // Resolve message with status replacement
        $messageEn = __($messageKey, ['order_id' => $order->id, 'status' => $statusEn], 'en');
        $messageAr = __($messageKey, ['order_id' => $order->id, 'status' => $statusAr], 'ar');

        try {
            // Check if user has device tokens
            $tokens = $user->deviceTokens->pluck('token')->filter()->unique()->values()->all();

            $user->notify(new PushNotificationMessage(
                titleAr: $titleAr,
                titleEn: $titleEn,
                messageAr: $messageAr,
                messageEn: $messageEn,
                to: null,
                tokens: $tokens,
                type: 'order_status_update',
                additionalData: ['id' => $order->id, 'order_id' => $order->id, 'status' => $newStatus]
            ));

        } catch (\Exception $e) {
            Log::error("Failed to send user notification: {$e->getMessage()}", [
                'order_id' => $order->id,
                'user_id' => $user->id,
            ]);
        }
    }

    protected function notifyStores(
        string $titleKey,
        string $messageKey,
        array $replacements = [],
        string $type = 'general',
        array $additionalData = []
    ): void {
        try {
            $stores = Store::where('is_active', true)->get();

            if ($stores->isEmpty()) {
                Log::warning('No active stores to notify');

                return;
            }

            $titleEn = __($titleKey, $replacements, 'en');
            $titleAr = __($titleKey, $replacements, 'ar');
            $messageEn = __($messageKey, $replacements, 'en');
            $messageAr = __($messageKey, $replacements, 'ar');

            Notification::send($stores, new PushNotificationMessage(
                titleAr: $titleAr,
                titleEn: $titleEn,
                messageAr: $messageAr,
                messageEn: $messageEn,
                type: $type,
                additionalData: $additionalData
            ));

        } catch (\Throwable $e) {
            Log::error('Failed to notify stores', [
                'error' => $e->getMessage(),
                'type' => $type,
            ]);
        }
    }

    public function notifyOrderRequestResolution(Order $order, string $action): void
    {
        $user = $order->user;
        if (! $user) {
            return;
        }

        $isApproved = $action === 'accept';
        $titleKey = $isApproved ? 'notifications.order_cancellation_approved_title' : 'notifications.order_cancellation_rejected_title';
        $messageKey = $isApproved ? 'notifications.order_cancellation_approved_message' : 'notifications.order_cancellation_rejected_message';
        $type = $isApproved ? 'order_cancellation_approved' : 'order_cancellation_rejected';

        // Resolve title
        $titleEn = __($titleKey, [], 'en');
        $titleAr = __($titleKey, [], 'ar');

        // Resolve message with replacement
        $messageEn = __($messageKey, ['order_id' => $order->id], 'en');
        $messageAr = __($messageKey, ['order_id' => $order->id], 'ar');

        try {
            $tokens = $user->deviceTokens->pluck('token')->filter()->unique()->values()->all();

            $user->notify(new PushNotificationMessage(
                titleAr: $titleAr,
                titleEn: $titleEn,
                messageAr: $messageAr,
                messageEn: $messageEn,
                to: null,
                tokens: $tokens,
                type: $type,
                additionalData: ['order_id' => $order->id, 'id' => $order->id]
            ));
        } catch (\Exception $e) {
            Log::error("Failed to send order resolution notification: {$e->getMessage()}");
        }
    }

    public function notifyNewCoupon(\Modules\Coupon\Models\Coupon $coupon): void
    {
        $discount = $coupon->discount_percent
            ? $coupon->discount_percent.'%'
            : $coupon->discount_amount;

        $this->notifyStores(
            'notifications.new_coupon_title',
            'notifications.new_coupon_message',
            [
                'code' => $coupon->code,
                'discount' => $discount,
                'discount_amount' => $coupon->discount_amount ?? 0,
                'discount_percent' => $coupon->discount_percent ?? 0,
            ],
            'new_coupon',
            [
                'coupon_id' => $coupon->id,
                'code' => $coupon->code,
                'discount_value' => $discount,
                'discount_amount' => $coupon->discount_amount ?? 0,
                'discount_percent' => $coupon->discount_percent ?? 0,
            ]
        );
    }
}
