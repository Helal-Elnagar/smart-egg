<?php

namespace Modules\Admin\Services;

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

        if (! Hash::check($credentials['password'], $admin?->password)) {
            noty()->error('password invalid!');

            return back();
        }

        if (! $admin->isActive()) {
            noty()->error('admin is not active !');

            return back();
        }

        auth()->guard('dashboard')->login($admin);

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
