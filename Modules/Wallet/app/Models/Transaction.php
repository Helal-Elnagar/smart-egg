<?php

namespace Modules\Wallet\Models;

use App\Models\User;
use App\Traits\LogsLocalizedActivity;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Dashboard\Models\PaymentMethod;
use Modules\Wallet\Enums\TransactionStatus;
use Modules\Wallet\Enums\TransactionType;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Transaction extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, LogsLocalizedActivity, Searchable;

    protected $fillable = [
        'user_id',
        'payment_method_id',
        'transactionable_id',
        'transactionable_type',
        'reference',
        'type',
        'status',
        'amount',
        'balance_before',
        'balance_after',
        'description',
        'meta',
    ];

    protected $casts = [
        'type' => TransactionType::class,
        'status' => TransactionStatus::class,
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'meta' => 'array',
    ];

    /**
     * Searchable trait configuration
     */
    protected $searchableFields = ['type', 'status'];

    protected $sortableColumns = ['id', 'reference', 'amount', 'status', 'type', 'created_at'];

    protected $searchDateField = 'created_at';

    /**
     * Get filterable fields
     */
    protected $filterableFields = ['user_id', 'type', 'status', 'reference', 'transactionable_type', 'transactionable_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function transactionable(): \Illuminate\Database\Eloquent\Relations\MorphTo
    {
        return $this->morphTo();
    }

    public function scopePending($query)
    {
        return $query->where('status', TransactionStatus::PENDING);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', TransactionStatus::COMPLETED);
    }

    public function scopeFailed($query)
    {
        return $query->where('status', TransactionStatus::FAILED);
    }

    public function scopeOfType($query, TransactionType $type)
    {
        return $query->where('type', $type);
    }

    protected static function booted()
    {
        static::creating(function ($transaction) {
            $transaction->reference = 'TXN-'.strtoupper(uniqid());
        });
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('receipts')
            ->useDisk('media')
            ->useFallbackUrl(null)
            ->useFallbackPath(null);
    }
}
