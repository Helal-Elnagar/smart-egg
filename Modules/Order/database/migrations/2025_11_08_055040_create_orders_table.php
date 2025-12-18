<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Dashboard\Models\Reason;
use Modules\Order\Enums\OrderStatus;
use Modules\Order\Enums\PaymentMethod;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->morphs('user');
            $table->foreignId('coupon_id')->nullable()->constrained('coupons')->onDelete('set null');
            $table->string('order_number')->unique();
            $table->decimal('subtotal', 10, 2);
            $table->decimal('vat_amount', 10, 2);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('wallet_deduction', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->foreignIdFor(Reason::class)->nullable()->constrained('reasons')->onDelete('set null');
            $table->text('reason_notes')->nullable();
            $table->string('status')->default('pending'); // pending, paid, shipped, delivered, canceled
            $table->string('payment_method')->nullable();
            $table->foreignId('payment_method_id')->nullable()->constrained('payment_methods')->onDelete('set null');
            $table->foreignId('address_id')->nullable()->constrained('addresses')->onDelete('set null');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
