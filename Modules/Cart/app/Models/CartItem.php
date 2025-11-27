<?php

namespace Modules\Cart\Models;

use App\Traits\LogsLocalizedActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Product\Models\Product;

class CartItem extends Model
{
    use HasFactory, LogsLocalizedActivity;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'cart_id',
        'product_id',
        'quantity',
        'price',
        'total',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'price' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Calculate total for this item (without recalculating cart)
     */
    public function calculateItemTotal(): void
    {
        $this->total = $this->price * $this->quantity;
        $this->save();
    }
}
