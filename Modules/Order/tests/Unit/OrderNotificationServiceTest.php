<?php

namespace Modules\Order\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Modules\Admin\Models\Admin;
use Modules\Notification\Notifications\PushNotificationMessage;
use Modules\Order\App\Services\OrderNotificationService;
use Modules\Order\Models\Order;
use Modules\Organiztion\App\Models\Organization;
use Modules\Stores\App\Models\Store;
use Modules\Supplier\App\Models\Supplier;
use Tests\TestCase;

class OrderNotificationServiceTest extends TestCase
{
    use RefreshDatabase;

    protected OrderNotificationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new OrderNotificationService();
    }

    protected function createAdmin()
    {
        return Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);
    }

    public function test_it_notifies_admins_on_new_order()
    {
        Notification::fake();
        $this->createAdmin();

        $order = new Order();
        $order->id = 123;
        $order->order_number = '#12345';

        $this->service->notifyNewOrder($order);

        Notification::assertSentTo(
            Admin::all(),
            PushNotificationMessage::class,
            function ($notification) use ($order) {
                return $notification->additionalData['id'] === $order->id &&
                       $notification->type === 'new_order';
            }
        );
    }

    public function test_it_notifies_admins_on_order_cancellation()
    {
        Notification::fake();
        $this->createAdmin();

        $order = new Order();
        $order->id = 456;

        $this->service->notifyOrderCancellation($order);

        Notification::assertSentTo(
            Admin::all(),
            PushNotificationMessage::class,
            function ($notification) use ($order) {
                return $notification->additionalData['id'] === $order->id &&
                       $notification->type === 'cancel_order';
            }
        );
    }

    public function test_it_notifies_admins_on_order_report()
    {
        Notification::fake();
        $this->createAdmin();

        $order = new Order();
        $order->id = 789;

        $this->service->notifyOrderReport($order);

        Notification::assertSentTo(
            Admin::all(),
            PushNotificationMessage::class,
            function ($notification) use ($order) {
                return $notification->additionalData['id'] === $order->id &&
                       $notification->type === 'report_order';
            }
        );
    }

    public function test_it_notifies_admins_on_new_supplier()
    {
        Notification::fake();
        $this->createAdmin();

        $supplier = new Supplier();
        $supplier->id = 101;
        $supplier->name = 'Test Supplier';

        $this->service->notifyNewSupplier($supplier);

        Notification::assertSentTo(
            Admin::all(),
            PushNotificationMessage::class,
            function ($notification) use ($supplier) {
                return $notification->additionalData['id'] === $supplier->id &&
                       $notification->type === 'new_supplier';
            }
        );
    }

    public function test_it_notifies_admins_on_new_organization()
    {
        Notification::fake();
        $this->createAdmin();

        $organization = new Organization();
        $organization->id = 202;
        $organization->establishment_name = 'Test Organization';

        $this->service->notifyNewOrganization($organization);

        Notification::assertSentTo(
            Admin::all(),
            PushNotificationMessage::class,
            function ($notification) use ($organization) {
                return $notification->additionalData['id'] === $organization->id &&
                       $notification->type === 'new_organization';
            }
        );
    }

    public function test_it_notifies_admins_on_new_store()
    {
        Notification::fake();
        $this->createAdmin();

        $store = new Store();
        $store->id = 303;
        $store->full_name = 'Test Store';

        $this->service->notifyNewStore($store);

        Notification::assertSentTo(
            Admin::all(),
            PushNotificationMessage::class,
            function ($notification) use ($store) {
                return $notification->additionalData['id'] === $store->id &&
                       $notification->type === 'new_store';
            }
        );
    }

    public function test_it_does_not_send_notification_if_no_active_admins()
    {
        Notification::fake();
        // No admin created

        $order = new Order();
        $order->id = 123;

        $this->service->notifyNewOrder($order);

        Notification::assertNothingSent();
    }
}
