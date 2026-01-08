<?php

namespace Modules\Stores\App\Services;

use App\Facades\Responder;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Modules\Order\App\Services\OrderNotificationService;
use Modules\Stores\App\Http\Resources\StoreResource;
use Modules\Stores\App\Repositories\StoreRepository;

class StoreService
{
    public function __construct(
        public StoreRepository $repository,
        public OrderNotificationService $notificationService
    ) {}

    public function register(array $data): JsonResponse
    {
        foreach ([
            'commercial_registration_image',
        ] as $mediaField) {
            unset($data[$mediaField]);
        }

        $data['password'] = Hash::make($data['password']);
        $data['account_status'] = 'pending';

        $store = $this->repository->store($data);

        $store->generateAndSendOtp();

        $this->notificationService->notifyNewStore($store);

        return Responder::success(new StoreResource($store), __('تم إرسال الكود بنجاح'), 201);
    }

    public function verifyOtp(array $data): JsonResponse
    {
        $store = $this->repository->getByMobile($data['mobile_number']);

        if (! $store) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        if (! $store->verifyAndDeleteOtp($data['otp'])) {
            return Responder::error(__('Invalid OTP code.'), [], 422);
        }

        $store->update(['otp_verified' => true]);

        return Responder::success(__('OTP verified successfully'));
    }

    public function resendOtp(string $mobile): JsonResponse
    {
        $store = $this->repository->getByMobile($mobile);
        if (! $store) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        try {
            $store->resendOtp();
        } catch (\Exception $e) {
            return Responder::error($e->getMessage(), [], 429);
        }

        return Responder::success(__('OTP sent successfully.'));
    }

    public function login(array $credentials): JsonResponse
    {
        $store = $this->repository->getByMobile($credentials['mobile_number']);
        
        try {
            if (!$store || !Hash::check($credentials['password'], $store->password)) {
                return Responder::error(__('Input data does not match our records'), [], 403);
            }
        } catch (\RuntimeException $e) {
            // Handle cases where password is not a valid bcrypt hash
            return Responder::error(__('Input data does not match our records'), [], 403);
        }

        if (! $store->otp_verified) {
            return Responder::error(__('Your account is not verified yet.'), [], 413);
        }

        if ($store->account_status == 'pending') {
            return Responder::error(__('Your account is pending approval.'), [], 403);
        }

        if ($store->account_status == 'rejected') {
            return Responder::error(__('Your account has been rejected by the administration.'), [], 403);
        }

        // if (! $store->is_active) {
        //     return Responder::error(__('Your account has been suspended by the administration.'), [], 403);
        // }

        $token = $store->createToken('device');

        return Responder::success([
            'token' => $token->plainTextToken,
            'store' => new StoreResource($store),
        ]);
    }

    public function deleteAccount($store): JsonResponse
    {
        $prefix = 'deleted_' . time() . '_';

        $store->update([
            'email' => $prefix . $store->email,
            'mobile_number' => $prefix . $store->mobile_number,
            'commercial_registration_number' => $prefix . $store->commercial_registration_number,
            'tax_number' => $prefix . $store->tax_number,
        ]);

        $store->tokens()->delete();
        $store->delete();

        return Responder::success(__('Account deleted successfully'));
    }


    public function logout(): JsonResponse
    {
        try {
            /** @var \Laravel\Sanctum\PersonalAccessToken $token */
            $token = request()->user()->currentAccessToken();
            if ($token) {
                $token->delete();
            }

            return Responder::success(__('Logged out successfully'));
        } catch (\Exception $e) {
            return Responder::error(__('Error during logout'), [], 500);
        }
    }

    public function updateStatus(int $id, string $status): bool
    {
        return (bool) ($this->repository->update($id, ['account_status' => $status]));
    }

    public function sendResetPasswordOtp(array $data): JsonResponse
    {
        $store = $this->repository->getByMobile($data['mobile_number']);

        if (! $store) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        $store->generateAndSendOtp();

        return Responder::success(__('OTP sent successfully.'));
    }

       public function verifyResetPasswordOtp(array $data): JsonResponse
    {
        $user = $this->repository->getByMobile($data['mobile_number']);

        if (! $user) {
            return Responder::error(__('Not Found'), [], 404);
        }

        if(! $user->verifyAndMarkOtp($data['otp'])) {
            return Responder::error('The provided OTP does not match this phone number.', [], 422);
        }

        return Responder::success(__('OTP verified successfully.'));
    }

    public function resetPasswordWhenLogout(array $data): JsonResponse
    {
        $user = $this->repository->getByMobile($data['mobile_number']);

        if (! $user) {
            return Responder::error(__('Not Found'), [], 404);
        }

        if(! $user->isOtpVerified()) {
            return Responder::error('Please verify your OTP first.', [], 422);
        }

        if (Hash::check($data['password'], $user->password)) {
            return Responder::error(__('New password cannot be the same as the old password.'), [], 422);
        }

        $user->update([
            'password' => Hash::make($data['password']),
        ]);

        $user->deleteOtp();

        return Responder::success(__('Password reset successfully'));
    }
}