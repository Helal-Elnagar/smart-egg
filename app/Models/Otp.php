<?php

namespace App\Models;

use App\Traits\LogsLocalizedActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Otp extends Model
{
    use LogsLocalizedActivity;

    protected $fillable = [
        'otpable_type',
        'otpable_id',
        'user_id',
        'otp',
        'attempts',
        'attempts_finished_at',
        'expired_at',
    ];

    protected function casts(): array
    {
        return [
            'expired_at' => 'datetime',
            'attempts_finished_at' => 'datetime',
            'attempts' => 'integer',
        ];
    }

    /**
     * Get the parent otpable model (polymorphic).
     */
    public function otpable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the user that owns the OTP (for backward compatibility).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted(): void
    {
        static::creating(function (Otp $otp) {
            // Set expired_at if not provided
            if (! $otp->expired_at) {
                $otp->expired_at = now()->addMinutes(5);
            }

            // Set attempts if not provided
            if (! $otp->attempts) {
                $otp->attempts = 3;
            }
        });
    }
}
