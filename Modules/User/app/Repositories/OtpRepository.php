<?php

namespace Modules\User\Repositories;

use App\Models\Otp;
use App\Repositories\ModelRepositories;

class OtpRepository extends ModelRepositories
{
    public function __construct(public Otp $otp)
    {
        $this->model = $otp;
    }

    public function getLastOtpByUser(int $userId): ?Otp
    {
        return $this->otp->where('user_id', $userId)->latest()->first();
    }

    public function deleteOtpByUser(int $userId): int
    {
        return $this->otp->where('user_id', $userId)->delete();
    }

    public function decrementAttempts(int $id): bool
    {
        $model = $this->otp->find($id);

        return (bool) ($model?->decrement('attempte'));
    }

    public function existsForUserByCode(int $userId, string $otpCode): bool
    {
        return $this->otp->where('user_id', $userId)->where('otp', $otpCode)->exists();
    }

    /**
     * Backward-compatible method; prefer existsForUserByCode
     */
    public function CheckThisUserMatchOtp(int $userId, string $otpCode): bool
    {
        return $this->existsForUserByCode($userId, $otpCode);
    }

  

    /**
     * Backward-compatible method; prefer hasAttemptsRemaining
     */
    public function checkOtpAttempteByUser(int $userId): bool
    {
        return $this->hasAttemptsRemaining($userId);
    }

    public function hasAttemptsRemaining(int $userId): bool
    {
        return $this->otp->where('user_id', $userId)
            ->where('attempte', '>', 1)
            ->exists();
    }
}
