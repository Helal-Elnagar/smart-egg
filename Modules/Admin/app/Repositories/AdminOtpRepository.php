<?php

namespace Modules\Admin\Repositories;

use Modules\Admin\Models\AdminOtp;

class AdminOtpRepository
{
    public function __construct(public AdminOtp $otp) {}

    public function createForAdmin($adminId, $code)
    {
        return $this->otp->create([
            'admin_id' => $adminId,
            'otp' => $code,
        ]);
    }

    public function getLastOtpByAdmin($adminId)
    {
        return $this->otp->where('admin_id', $adminId)->latest()?->first();
    }

    public function deleteOtpByAdmin($adminId)
    {
        return $this->otp->where('admin_id', $adminId)->delete();
    }

    public function decrement($id)
    {
        return $this->otp->find($id)?->decrement('attempte');
    }

    public function checkMatch($adminId, $otpCode)
    {
        return $this->otp->where('admin_id', $adminId)->where('otp', $otpCode)->exists();
    }

    public function hasAttempts($adminId)
    {
        return $this->otp->where('admin_id', $adminId)
            ->where('attempte', '>', 0)
            ->exists();
    }
}
