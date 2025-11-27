<?php

namespace Modules\User\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\User\App\Http\Requests\AuthRequest;
use Modules\User\Services\UserService;

class AuthController extends Controller
{
    public function __construct(public UserService $userService) {}

    /**
     * POST `/api/user/login`
     */
    public function login(AuthRequest $request): JsonResponse
    {
        return $this->userService->loginApi($request->validated());
    }

    /**
     * POST `/api/user/logout`
     */
    public function logout(): JsonResponse
    {
        return $this->userService->logoutApi();
    }
}
