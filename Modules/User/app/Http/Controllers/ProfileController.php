<?php

namespace Modules\User\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\User\App\Http\Requests\UpdateProfileRequest;
use Modules\User\Services\UserService;

class ProfileController extends Controller
{
    public function __construct(public UserService $userService) {}

    /**
     * GET `/api/user/profile`
     */
    public function index(): JsonResponse
    {
        return $this->userService->getUserAuth();
    }

    /**
     * PUT `/api/user/update-profile`
     */
    public function update(UpdateProfileRequest $request): JsonResponse
    {
        return $this->userService->updateUser($request->validated());
    }
}
