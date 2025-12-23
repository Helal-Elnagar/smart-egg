<?php

namespace Modules\Admin\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Modules\Admin\Repositories\AdminRepository;

class AdminService
{
    public function __construct(public AdminRepository $adminRepository) {}

    public function updateAdmin($id, $data)
    {
        if (isset($data['password']) && $data['password']) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        return $this->adminRepository->update($id, $data);
    }

    public function loginAdmin($credentials)
    {
        $admin = $this->adminRepository->getAdminByEmail($credentials['email']);

        if ($admin) {
            $lockKey = 'admin_login_lock:'.$admin->id;
            if (Cache::has($lockKey)) {
                noty()->error('تم قفل الحساب مؤقتًا بسبب محاولات تسجيل دخول فاشلة. الرجاء المحاولة لاحقًا');

                return back();
            }
        }

        if (! Hash::check($credentials['password'], $admin?->password)) {
            if ($admin) {
                $attemptKey = 'admin_login_attempts:'.$admin->id;
                Cache::add($attemptKey, 0, now()->addHours(12));
                $attempts = Cache::increment($attemptKey);

                if ($attempts >= 10) {
                    Cache::put('admin_login_lock:'.$admin->id, 'locked', now()->addHours(12)->addMinutes(30));
                    Cache::forget($attemptKey);
                    noty()->error('تم قفل الحساب لمدة 12 ساعة، ثم سيعاد فتحه تلقائيًا بعد 30 دقيقة إضافية');

                    return back();
                }

                noty()->error('كلمة المرور غير صحيحة');
            } else {
                noty()->error('كلمة المرور غير صحيحة');
            }

            return back();
        }

        if (! $admin->isActive()) {
            noty()->error('admin is not active !');

            return back();
        }

        if ($admin) {
            Cache::forget('admin_login_attempts:'.$admin->id);
        }

        auth()->guard('dashboard')->login($admin);

        if (isset($credentials['device_token']) && $credentials['device_token']) {
            $token = $credentials['device_token'];
            $existing = \App\Models\DeviceToken::where('token', $token)->first();
            if ($existing) {
                $existing->tokenable()->associate($admin);
                $existing->platform = 'web';
                $existing->last_used_at = now();
                $existing->save();
            } else {
                $admin->deviceTokens()->create([
                    'token' => $token,
                    'platform' => 'web',
                    'last_used_at' => now(),
                ]);
            }
        }

        noty()->success('تم تسجيل الدخول بنجاح');

        return to_route('dashboard.index');
    }

    public function logoutAdmin()
    {
        auth()->guard('dashboard')->logout();
        noty()->success('تم تسجيل الخروج بنجاح');

        return to_route('login');
    }
}
