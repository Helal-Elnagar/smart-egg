<?php

namespace Modules\Address\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Address\Models\Address;
use Modules\Stores\App\Models\Store;
use Tests\TestCase;

class AddressAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected Store $storeA;

    protected Store $storeB;

    protected Address $addressA;

    protected Address $addressB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->storeA = Store::query()->create([
            'full_name' => 'Store A',
            'mobile_number' => '0500000001',
            'email' => 'storeA@example.com',
            'password' => bcrypt('password'),
            'account_type' => 'grocery',
            'account_status' => 'approved',
        ]);

        $this->storeB = Store::query()->create([
            'full_name' => 'Store B',
            'mobile_number' => '0500000002',
            'email' => 'storeB@example.com',
            'password' => bcrypt('password'),
            'account_type' => 'grocery',
            'account_status' => 'approved',
        ]);

        $this->addressA = Address::query()->create([
            'name' => 'A Address',
            'receiver_name' => 'Receiver A',
            'phone' => '500000003',
            'lat' => 24.7136,
            'lang' => 46.6753,
            'description' => 'Address A',
            'is_default' => true,
            'addressable_type' => Store::class,
            'addressable_id' => $this->storeA->id,
        ]);

        $this->addressB = Address::query()->create([
            'name' => 'B Address',
            'receiver_name' => 'Receiver B',
            'phone' => '500000004',
            'lat' => 21.3891,
            'lang' => 39.8579,
            'description' => 'Address B',
            'is_default' => false,
            'addressable_type' => Store::class,
            'addressable_id' => $this->storeB->id,
        ]);

        $this->actingAs($this->storeA, 'sanctum');
    }

    public function test_index_returns_only_current_user_addresses(): void
    {
        $res = $this->getJson('/api/addresses')->assertStatus(200);
        $json = $res->json();

        // Ensure data exists
        $this->assertArrayHasKey('data', $json);
        $data = $json['data'];

        // Should include addressA and exclude addressB
        $ids = array_map(fn ($item) => $item['id'], $data);
        $this->assertContains($this->addressA->id, $ids);
        $this->assertNotContains($this->addressB->id, $ids);
    }

    public function test_show_returns_403_for_non_owned_address(): void
    {
        $this->getJson("/api/addresses/{$this->addressB->id}")
            ->assertStatus(403);
    }

    public function test_show_returns_404_for_nonexistent_address(): void
    {
        $this->getJson('/api/addresses/999999')
            ->assertStatus(404);
    }
}
