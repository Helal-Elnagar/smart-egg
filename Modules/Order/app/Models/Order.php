<?php

namespace Modules\Order\Models;

use App\Models\User;
use App\Traits\LogsLocalizedActivity;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Coupon\Models\Coupon;
use Modules\Dashboard\Models\PaymentMethod;
use Modules\Dashboard\Models\Reason;
use Modules\Order\Enums\OrderStatus;
use Modules\User\Models\Address;

class Order extends Model
{
    use HasFactory, LogsLocalizedActivity, Searchable, SoftDeletes;

    protected $fillable = [
        'user_id',
        'user_type',
        'coupon_id',
        'order_number',
        'subtotal',
        'vat_amount',
        'discount',
        'shipping_price',
        'purchase_fee',
        'financial_operations_fee',
        'platform_commission',
        'minimum_order_adjustment',
        'wallet_deduction',
        'total',
        'status',
        'previous_status',
        'payment_method',
        'payment_method_id',
        'reason_id',
        'reason_notes',
        'paid_at',
        'address_id',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'vat_amount' => 'decimal:2',
        'discount' => 'decimal:2',
        'shipping_price' => 'decimal:2',
        'purchase_fee' => 'decimal:2',
        'financial_operations_fee' => 'decimal:2',
        'platform_commission' => 'decimal:2',
        'minimum_order_adjustment' => 'decimal:2',
        'wallet_deduction' => 'decimal:2',
        'total' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    /**
     * Searchable trait configuration
     */
    protected $searchableFields = ['order_number'];

    protected $sortableColumns = ['id', 'order_number', 'total', 'status', 'created_at'];

    protected $searchDateField = 'created_at';

    public function statusHistory(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->latest();
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function user()
    {
        return $this->morphTo();
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function rate()
    {
        return $this->hasOne(OrderRate::class);
    }

    public function reason()
    {
        return $this->belongsTo(Reason::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    /**
     * Custom search scope override to include user relationships
     */
    public function scopeSearch($query, $searchArray = [])
    {
        // Ensure searchArray is an array
        $searchArray = is_array($searchArray) ? $searchArray : [];

        // Handle general search query (q parameter) with user relationship
        $search = $searchArray['search'] ?? $searchArray['q'] ?? null;
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', '%'.$search.'%')
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%'.$search.'%')
                            ->orWhere('email', 'like', '%'.$search.'%');
                    });
            });
        }

        // Handle status filter ONLY if status not already forced
        if (
            isset($searchArray['status']) &&
            $searchArray['status'] !== '' &&
            ! collect($query->getQuery()->wheres ?? [])
                ->contains(fn ($where) => ($where['type'] ?? null) === 'Basic'
                    && ($where['column'] ?? null) === 'status'
                )
        ) {
            $status = $searchArray['status'];

            if (OrderStatus::isValid($status)) {
                $query->where('status', $status);
            }
        }

        // Handle date filters
        if (! empty($searchArray['date_from']) || ! empty($searchArray['created_at_min'])) {
            $dateFrom = $searchArray['date_from'] ?? $searchArray['created_at_min'];
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if (! empty($searchArray['date_to']) || ! empty($searchArray['created_at_max'])) {
            $dateTo = $searchArray['date_to'] ?? $searchArray['created_at_max'];
            $query->whereDate('created_at', '<=', $dateTo);
        }

        // Handle sorting
        $sortBy = $searchArray['sort_by'] ?? 'id';
        $sortDir = ($searchArray['sort_dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        // Alternative order parameter support
        if (isset($searchArray['order'])) {
            $sortDir = strtolower($searchArray['order']) === 'asc' ? 'asc' : 'desc';
        }

        // Get allowed sort columns from model property
        $allowedSort = $this->sortableColumns ?? ['id', 'order_number', 'total', 'status', 'created_at'];

        // Validate sort column
        if (! in_array($sortBy, $allowedSort, true)) {
            $sortBy = 'id';
        }

        return $query->orderBy($sortBy, $sortDir);
    }
}
