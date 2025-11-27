<?php

namespace Modules\Admin\Models;

use Illuminate\Database\Eloquent\Model;

class AdminOtp extends Model
{
    protected $fillable = [
        'admin_id', 'otp', 'expired_at', 'attempte',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    protected static function booted()
    {
        static::created(function (AdminOtp $otp) {
            $otp->update([
                'expired_at' => now()->addMinutes(5),
            ]);
        });
    }
}
