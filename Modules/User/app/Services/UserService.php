<?php

namespace Modules\User\Services;

use App\Facades\Responder;
use App\Notifications\SendOtp;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Modules\User\Repositories\OtpRepository;
use Modules\User\Repositories\UserRepository;
use Modules\User\Transformers\UserResource;

class UserService
{
    public function __construct(
        public UserRepository $userRepository,
        public OtpRepository $otpRepository
    ) {}

    public function store(array $data): JsonResponse
    {
        $user = $this->userRepository->store($data);

        // $otp = $this->createOtpAndSend($user->id);
        $user->generateAndSendOtp();

        return Responder::success('Registration completed. Please check your WhatsApp', [], 201);
    }

    public function updateRegister(array $credentials): JsonResponse
    {
        $user = $this->userRepository->getUserByPhone($credentials['phone']);

        if (! $user) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        if (! $user->verifyAndDeleteOtp($credentials['otp'])) {
            return Responder::error('The provided OTP does not match this phone number.', [], 422);
        }

        $this->userRepository->activeUser($credentials['phone']);

        return Responder::success('OTP verified successfully');
    }

    public function getUserByPhone(string $phone)
    {
        return $this->userRepository->getUserByPhone($phone);
    }

    public function loginApi(array $credentials): JsonResponse
    {
        $user = $this->userRepository->getUserByPhone($credentials['phone']);

        if (! $user) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        if (! $user->active()) {
            return Responder::error('Your account is not active yet.', [], 403);
        }

        if (! Hash::check($credentials['password'], $user->password)) {
            return Responder::error('Invalid password', [], 403);
        }

        // Create API token via Sanctum
        $token = $user->createToken('device');

        if (! empty($credentials['device_token'])) {
            $token = $credentials['device_token'];
            $existing = \App\Models\DeviceToken::where('token', $token)->first();
            if ($existing) {
                $existing->tokenable()->associate($user);
                $existing->platform = $credentials['device_platform'] ?? null;
                $existing->last_used_at = now();
                $existing->save();
            } else {
                $user->deviceTokens()->create([
                    'token' => $token,
                    'platform' => $credentials['device_platform'] ?? null,
                    'last_used_at' => now(),
                ]);
            }
        }

        return Responder::success([
            'token' => $token->plainTextToken,
            'user' => new UserResource($user),
        ]);
    }

    public function logoutApi(): JsonResponse
    {
        request()->user()->currentAccessToken()->delete();

        return Responder::success('Logged out successfully');
    }

    public function sendResetPasswordOtp(array $data): JsonResponse
    {
        $user = $this->userRepository->getUserByPhone($data['phone']);

        if (! $user) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        $user->generateAndSendOtp();

        return Responder::success('OTP sent successfully.');
    }

    public function resetPasswordWhenLogout(array $data): JsonResponse
    {
        $user = $this->userRepository->getUserByPhone($data['phone']);

        if (! $user) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        if (! $user->verifyAndDeleteOtp($data['otp'])) {
            return Responder::error('The provided OTP does not match this phone number.', [], 422);
        }

        $user->update([
            'password' => Hash::make($data['password']),
        ]);

        return Responder::success(__('Password reset successfully'));
    }

    public function getUserAuth(): JsonResponse
    {
        return Responder::success([
            'user' => new UserResource($this->AuthUser()),
        ]);
    }

    public function updateUser(array $data): JsonResponse
    {
        $user = $this->authUser();

        $this->userRepository->update($user->id, [
            'name' => $data['name'] ?? $user->name,
            'email' => $data['email'] ?? $user->email,
            'phone' => $data['phone'] ?? $user->phone,
        ]);

        if (isset($data['password']) && ! Hash::check($data['password'], $user->password)) {
            return Responder::error('Current password is incorrect.', [], 422);
        }

        if (isset($data['new_password']) && isset($data['password'])) {
            $this->userRepository->update($user->id, [
                'password' => Hash::make($data['new_password']),
            ]);
        }

        return Responder::success('User was updated');
    }

    private function authUser()
    {
        return auth()->user();
    }

    private function createOtpAndSend(int $userId): string
    {
        $user = $this->userRepository->find($userId);

        $code = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);

        $otp = $user->otp()->create([
            'otp' => $code,
        ]);

        $user->notify(new SendOtp($otp));

        return $otp->otp;
    }
}
