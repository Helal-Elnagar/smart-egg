<?php

namespace Modules\User\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\User\App\Http\Requests\ResetOtp;
use Modules\User\App\Http\Requests\SendResetPasswordRequest;
use Modules\User\Services\UserService;

class ResetPasswordController extends Controller
{
    public function __construct(public UserService $userService) {}

    /**
     * POST `/api/user/send-reset-password`
     */
    public function sendResetPassword(SendResetPasswordRequest $request): JsonResponse
    {
        return $this->userService->sendResetPasswordOtp($request->validated());
    }

    /**
     * POST `/api/user/reset-password`
     */
    public function resetPassword(ResetOtp $request): JsonResponse
    {
        return $this->userService->resetPasswordWhenLogout($request->validated());
    }
}
