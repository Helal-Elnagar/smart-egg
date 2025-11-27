<?php

namespace Modules\User\Services;

use App\Facades\Responder;
use App\Notifications\SendOtp;
use App\Traits\ApiResponseTrait;

use Illuminate\Http\JsonResponse;
use Modules\User\Repositories\OtpRepository;
use Modules\User\Repositories\UserRepository;

class OtpService
{
    public function __construct(public OtpRepository $otpRepository, public UserRepository $userRepository) {}

    public function delete(int $otpId): bool
    {
        return (bool) $this->otpRepository->delete($otpId);
    }

    public function checkAttempte(int $userId): bool
    {
        $otp = $this->otpRepository->getLastOtpByUser($userId);

        if (! $otp) {
            return false;
        }

        return ($otp->attempte ?? 0) > 0;
    }

    public function resendOtp(array $data): JsonResponse
    {
        $user = $this->userRepository->getUserByPhone($data['phone']);

        if (! $user) {
            return Responder::error(__('apis.not_found'), [], 404);
        }

        try {
            $user->resendOtp();
        } catch (\Exception $e) {
            return Responder::error($e->getMessage(), [], 400);
        }
        
        return Responder::success('OTP resent');
    }
}
