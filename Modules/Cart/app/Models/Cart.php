<?php

namespace Modules\Cart\Models;

use App\Models\User;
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
        'coupon_id',
        'vat_amount',
        'subtotal',
        'discount',
        'wallet_deduction',
        'total',
    ];

    protected $casts = [
        'vat_amount' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'wallet_deduction' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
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

        // Calculate VAT (assuming 15% VAT rate, adjust as needed)
        // $vatAmount = ($subtotal - $discount) * 0.15;
        $vatAmount = $subtotal * 0.15;
        $this->vat_amount = $vatAmount;

        // Calculate total with wallet deduction
        $walletDeduction = (float) ($this->wallet_deduction ?? 0);
        $payable = $subtotal - $discount + $vatAmount;
        if ($walletDeduction > $payable) {
            $walletDeduction = $payable;
        }
        $this->total = $payable - $walletDeduction;
        $this->save();
    }
}
