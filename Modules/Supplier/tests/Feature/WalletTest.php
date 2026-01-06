<?php

namespace Modules\Supplier\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Mockery;
use Modules\GateWays\Services\GatewayManager;
use Modules\Supplier\App\Models\Supplier;
use Modules\Wallet\Enums\TransactionStatus;
use Modules\Wallet\Enums\TransactionType;
use Modules\Wallet\Models\Transaction;
use Modules\Wallet\Models\Wallet;
use Tests\TestCase;

class WalletTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $supplier;

    protected function setUp(): void
    {
        parent::setUp();

        // Create settings table for testing as it is required by WalletService via setting() helper
        Schema::dropIfExists('settings');
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->nullable();
            $table->longText('value')->nullable();
            $table->timestamps();
        });

        // Create a supplier manually since factory might be missing
        $this->supplier = Supplier::create([
            'name' => 'Test Supplier',
            'email' => 'supplier@test.com',
            'phone' => '0500000000',
            'password' => Hash::make('password'),
            'account_type' => 'supplier',
            'is_active' => true,
            'review_status' => 'approved',
        ]);
        
        // Initialize wallet
        Wallet::create([
            'walletable_type' => Supplier::class,
            'walletable_id' => $this->supplier->id,
            'balance' => 1000, // Initial balance
        ]);
    }

    public function test_supplier_can_view_wallet()
    {
        $response = $this->actingAs($this->supplier, 'supplier')
            ->get(route('supplier.website.wallet'));

        $response->assertStatus(200);
        $response->assertSee('1,000.00'); // Check balance display
    }

    public function test_supplier_can_initiate_deposit()
    {
        // Mock GatewayManager
        $gatewayManagerMock = Mockery::mock(GatewayManager::class);
        $driverMock = Mockery::mock('stdClass'); // Generic mock object

        $driverMock->shouldReceive('createPaymentRequest')
            ->once()
            ->andReturn([
                'order_id' => 'inv_123456',
                'redirect_url' => 'https://gateway.com/pay',
            ]);

        $gatewayManagerMock->shouldReceive('driver')
            ->with('myfatoorah')
            ->andReturn($driverMock);

        $this->app->instance(GatewayManager::class, $gatewayManagerMock);

        $response = $this->actingAs($this->supplier, 'supplier')
            ->postJson(route('website.wallet.deposit'), [
                'amount' => 500,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 200,
                'data' => [
                    'redirect_url' => 'https://gateway.com/pay'
                ]
            ]);

        // Verify transaction created
        $this->assertDatabaseHas('transactions', [
            'transactionable_type' => Supplier::class,
            'transactionable_id' => $this->supplier->id,
            'amount' => 500,
            'type' => TransactionType::DEPOSIT->value,
            'status' => TransactionStatus::PENDING->value,
            'meta->gateway_reference' => 'inv_123456',
        ]);
    }

    public function test_supplier_can_request_withdrawal()
    {
        $response = $this->actingAs($this->supplier, 'supplier')
            ->postJson(route('supplier.website.wallet.withdraw'), [
                'amount' => 200,
            ]);

        $response->assertStatus(200)
            ->assertJson(['status' => 200]);

        // Verify transaction created
        $this->assertDatabaseHas('transactions', [
            'transactionable_type' => Supplier::class,
            'transactionable_id' => $this->supplier->id,
            'amount' => 200,
            'type' => TransactionType::WITHDRAWAL->value,
            'status' => TransactionStatus::PENDING->value,
            'balance_after' => 1000, // Should be same as before since not deducted
        ]);

        // Balance should NOT be deducted yet (it waits for Admin approval)
        $this->assertDatabaseHas('wallets', [
            'walletable_id' => $this->supplier->id,
            'balance' => 1000,
        ]);
    }

    public function test_supplier_cannot_withdraw_insufficient_balance()
    {
        $response = $this->actingAs($this->supplier, 'supplier')
            ->postJson(route('website.wallet.withdraw'), [
                'amount' => 5000, // More than 1000
            ]);

        // Responder::error typically returns 400
        $response->assertStatus(400);
    }
}
