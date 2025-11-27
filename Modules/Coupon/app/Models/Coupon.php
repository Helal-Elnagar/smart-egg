<?php

namespace Modules\Coupon\Models;

use App\Traits\LogsLocalizedActivity;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
    use HasFactory, LogsLocalizedActivity, Searchable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'discount_amount',
        'discount_percent',
        'min_purchase',
        'valid_from',
        'valid_until',
        'usage_times',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'discount_amount' => 'decimal:2',
        'min_purchase' => 'decimal:2',
        'valid_from' => 'date',
        'valid_until' => 'date',
        'usage_times' => 'integer',
        'is_active' => 'boolean',
    ];

    protected $searchableFields = ['code'];

    protected $sortableColumns = ['id', 'code', 'is_active', 'created_at'];

    protected $searchDateField = 'created_at';

    /**
     * Check if coupon is valid
     */
    public function isValid(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $now = now();

        if ($this->valid_from && $now->lt($this->valid_from)) {
            return false;
        }

        if ($this->valid_until && $now->gt($this->valid_until)) {
            return false;
        }

        // Note: Usage tracking would require a pivot table or usage tracking table
        // For now, we only check if usage_times is set (0 means unlimited)
        // if ($this->usage_times > 0 && $this->used_count >= $this->usage_times) {
        //     return false;
        // }

        return true;
    }

    /**
     * Calculate discount amount
     */
    public function calculateDiscount(float $amount): float
    {
        if ($this->discount_amount) {
            return min($this->discount_amount, $amount);
        }

        if ($this->discount_percent) {
            return ($amount * $this->discount_percent) / 100;
        }

        return 0;
    }
}
