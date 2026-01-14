<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Modules\Notification\Notifications\PushNotificationMessage;
use Modules\Order\App\Services\OrderNotificationService;
use Modules\Order\Models\Order;
use Tests\TestCase;

class OrderNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_notify_order_status_change()
    {
        Notification::fake();

        // Create a user manually
        $user = new User;
        $user->name = 'Test User';
        $user->email = 'test'.uniqid().'@example.com';
        $user->password = bcrypt('password');
        $user->save();

        // Create an order manually to avoid factory dependencies
        $order = new Order;
        $order->user_id = $user->id;
        $order->status = 'pending';
        // Add dummy values for potentially required fields
        $order->total = 100;
        $order->sub_total = 100;
        $order->tax = 0;
        $order->discount = 0;
        $order->delivery_fee = 0;
        $order->grand_total = 100;
        $order->reference_no = 'ORD-'.uniqid();
        $order->save();

        $service = app(OrderNotificationService::class);
        $newStatus = 'processing';

        $service->notifyOrderStatusChange($order, $newStatus);

        Notification::assertSentTo(
            [$user],
            PushNotificationMessage::class,
            function ($notification, $channels) use ($order, $newStatus) {
                // Expected values
                $expectedTitleEn = 'Order Status Update';
                $expectedMessageEn = "Order #{$order->id} status has been updated to Processing.";

                // For debugging if test fails
                if ($notification->titleEn !== $expectedTitleEn) {
                    dump('Title Mismatch:', $notification->titleEn, $expectedTitleEn);
                }
                if ($notification->messageEn !== $expectedMessageEn) {
                    dump('Message Mismatch:', $notification->messageEn, $expectedMessageEn);
                }

                return $notification->titleEn === $expectedTitleEn &&
                       $notification->messageEn === $expectedMessageEn &&
                       $notification->additionalData['status'] === $newStatus;
            }
        );
    }
}
