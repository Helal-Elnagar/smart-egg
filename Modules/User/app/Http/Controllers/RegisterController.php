<?php

namespace Modules\User\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\User\App\Http\Requests\RegisterRequest;
use Modules\User\App\Http\Requests\SendResetOtp;
use Modules\User\App\Http\Requests\UpdateRegister;
use Modules\User\Services\OtpService;
use Modules\User\Services\UserService;

class RegisterController extends Controller
{
    public function __construct(public UserService $userService, public OtpService $otpService) {}

    /**
     * POST `/api/user/register`
     */
    public function store(RegisterRequest $request): JsonResponse
    {
        return $this->userService->store($request->validated());
    }

    /**
     * POST `/api/user/verfiy-otp`
     */
    public function update(UpdateRegister $request): JsonResponse
    {
        return $this->userService->updateRegister($request->validated());
    }

    /**
     * POST `/api/user/resend-otp`
     */
    public function resendOtp(SendResetOtp $request): JsonResponse
    {
        return $this->otpService->resendOtp($request->validated());
    }
}
