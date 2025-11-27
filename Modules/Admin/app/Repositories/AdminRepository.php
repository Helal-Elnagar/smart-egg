<?php

namespace Modules\Admin\Repositories;

use App\Repositories\ModelRepositories;
use Modules\Admin\Models\Admin;

class AdminRepository extends ModelRepositories
{
    public function __construct(public Admin $admin)
    {
        parent::__construct($admin);
    }

    public function getAdminByPhone($phone)
    {
        return $this->admin->where('phone', $phone)?->first();
    }

    public function getAdminByEmail($email)
    {
        return $this->admin->where('email', $email)?->first();
    }
}
