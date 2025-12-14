<?php

namespace Modules\Address\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Address\Models\Address;
use Modules\Stores\App\Models\Store;
use Tests\TestCase;

class AddressCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_address_for_store_and_set_default(): void
    {
        $store = Store::query()->create([
            'full_name' => 'Test Store',
            'mobile_number' => '0500000000',
            'email' => 'store@example.com',
            'password' => bcrypt('password'),
            'account_type' => 'grocery',
            'account_status' => 'approved',
        ]);

        $payload = [
            'name' => 'Main Branch',
            'receiver_name' => 'Manager',
            'phone' => '0500000001',
            'lat' => 24.7136,
            'lang' => 46.6753,
            'description' => 'Head office',
            'is_default' => true,
            'addressable_type' => Store::class,
            'addressable_id' => $store->id,
        ];

        $res = $this->postJson('/api/addresses', $payload)->assertStatus(200);
        $data = $res->json();
        $this->assertTrue((bool) ($data['is_default'] ?? false));

        $this->assertDatabaseHas('addresses', [
            'addressable_type' => Store::class,
            'addressable_id' => $store->id,
            'is_default' => true,
        ]);
    }

    public function test_polymorphic_relation_store_addresses(): void
    {
        $store = Store::query()->create([
            'full_name' => 'Test Store 2',
            'mobile_number' => '0500000002',
            'email' => 'store2@example.com',
            'password' => bcrypt('password'),
            'account_type' => 'grocery',
            'account_status' => 'approved',
        ]);

        $a = Address::query()->create([
            'name' => 'Branch A',
            'receiver_name' => 'A',
            'phone' => '0500000003',
            'addressable_type' => Store::class,
            'addressable_id' => $store->id,
        ]);

        $b = Address::query()->create([
            'name' => 'Branch B',
            'receiver_name' => 'B',
            'phone' => '0500000004',
            'addressable_type' => Store::class,
            'addressable_id' => $store->id,
        ]);

        $this->assertCount(2, $store->addresses()->get());
    }
}
