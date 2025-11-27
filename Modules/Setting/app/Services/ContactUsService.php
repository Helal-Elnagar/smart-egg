<?php

namespace Modules\Setting\Services;

use Illuminate\Support\Facades\Auth;
use Modules\Setting\Models\ContactUs;

class ContactUsService
{
    public function store(array $data)
    {
        $data['user_id'] = Auth::id();

        return ContactUs::create($data);
    }
}
