<?php

namespace Modules\Cart\Models;

use App\Traits\LogsLocalizedActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Coupon\Models\Coupon;

class Cart extends Model
{
    use HasFactory, LogsLocalizedActivity, SoftDeletes;

    protected $fillable = [
        'user_id',
        'user_type',
        'coupon_id',
        'vat_amount',
        'subtotal',
        'discount',
        'wallet_deduction',
        'delivery_fee',
        'total',
    ];

    protected $casts = [
        'vat_amount' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'wallet_deduction' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function user()
    {
        return $this->morphTo();
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Calculate cart totals based on items
     */
    public function calculateTotals()
    {
        $subtotal = $this->cartItems->sum('total');
        $this->subtotal = $subtotal;

        // Calculate discount from coupon if exists
        $discount = 0;
        if ($this->coupon) {
            $discount = $this->coupon->calculateDiscount($subtotal);
        }
        $this->discount = $discount;

        // Calculate VAT
        $vatPercent = (float) setting('fees_vat_percent', 15);
        $vatRate = $vatPercent / 100;
        $vatAmount = round($subtotal * $vatRate, 2);
        $this->vat_amount = $vatAmount;

        // Delivery fee from settings
        $this->delivery_fee = (float) setting('fees_fixed_shipping_fee', 0);

        // Calculate total with wallet deduction
        $walletDeduction = (float) ($this->wallet_deduction ?? 0);
        $payable = $subtotal - $discount + $vatAmount + (float) ($this->delivery_fee ?? 0);
        if ($walletDeduction > $payable) {
            $walletDeduction = $payable;
        }
        $this->total = $payable - $walletDeduction;
        $this->save();
    }
}
