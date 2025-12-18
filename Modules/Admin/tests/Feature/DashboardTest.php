<?php

namespace Modules\Admin\Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Modules\Admin\Models\Admin;
use Modules\Order\Models\Order;
use Modules\Product\Models\Product;
use Modules\Order\Enums\OrderStatus;
use Modules\Supplier\App\Models\Supplier;
use Modules\Organiztion\App\Models\Organization;
use Modules\Stores\App\Models\Store;
use Spatie\Permission\Models\Permission;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_page_loads_with_stats()
    {
        // Create permissions required by sidebar
        $permissions = [
            'product.market',
            'settings',
            'dashboard.settings',
            'product.market.prices',
            'product.market.observation',
            'categories',
            'products',
            'pages',
            'faqs',
            'banners',
            'integrations',
            'client-reviews',
            'roles',
            'landing-settings',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'dashboard']);
        }

        // Create an admin user for authentication
        $admin = Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);
        
        $admin->givePermissionTo($permissions);

        // Create a regular user for orders
        $user = User::create([
            'name' => 'Regular User',
            'email' => 'user@test.com',
            'password' => bcrypt('password'),
            'type' => 'client',
        ]);

        // Create delivery user
        User::create([
            'name' => 'Delivery User',
            'email' => 'delivery@test.com',
            'password' => bcrypt('password'),
            'type' => 'delivery',
        ]);

        // Create Supplier
        Supplier::create([
            'name' => 'Test Supplier',
            'email' => 'supplier@test.com',
            'phone' => '0500000001',
            'password' => bcrypt('password'),
            'account_type' => 'supplier',
        ]);

        // Create Organization
        Organization::create([
            'full_name' => 'Test Organization',
            'email' => 'org@test.com',
            'mobile_number' => '0500000002',
            'password' => bcrypt('password'),
            'account_type' => 'company',
            'establishment_name' => 'Test Est',
            'commercial_registration_number' => '123456',
            'registration_issue_date' => now(),
            'registration_expiry_date' => now()->addYear(),
            'tax_number' => '123',
            'legal_agent_name' => 'Agent',
        ]);

        // Create Store
        Store::create([
            'full_name' => 'Test Store',
            'email' => 'store@test.com',
            'mobile_number' => '0500000003',
            'password' => bcrypt('password'),
            'account_type' => 'grocery',
            'commercial_registration_number' => '654321',
            'registration_issue_date' => now(),
            'registration_expiry_date' => now()->addYear(),
            'tax_number' => '321',
        ]);

        // Create some data
        Order::create([
            'user_id' => $user->id,
            'user_type' => User::class,
            'status' => OrderStatus::PENDING->value,
            'subtotal' => 90,
            'vat_amount' => 10,
            'discount' => 0,
            'wallet_deduction' => 0,
            'total' => 100,
            'order_number' => 'ORD-001'
        ]);
        
        Order::create([
            'user_id' => $user->id,
            'user_type' => User::class,
            'status' => OrderStatus::DELIVERED->value,
            'subtotal' => 180,
            'vat_amount' => 20,
            'discount' => 0,
            'wallet_deduction' => 0,
            'total' => 200,
            'order_number' => 'ORD-002'
        ]);

        Product::create([
            'name' => 'Test Product',
            'is_active' => true,
            'product_type' => 'egg' // assuming required
        ]);

        // Act
        $response = $this->actingAs($admin, 'dashboard')->get(route('dashboard.index'));

        // Assert
        $response->assertStatus(200);
        $response->assertViewIs('admin::index');
        
        // Check if stats are passed to view
        $response->assertViewHas('stats', function ($stats) {
            return $stats['orders_total'] === 2
                && $stats['orders_pending'] === 1
                && $stats['orders_completed'] === 1
                && $stats['products_total'] === 1
                && $stats['suppliers'] === 1
                && $stats['organizations'] === 1
                && $stats['stores'] === 1
                && $stats['deliveries'] === 1;
        });
    }
}
