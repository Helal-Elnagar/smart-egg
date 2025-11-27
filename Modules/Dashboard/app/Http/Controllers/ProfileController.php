<?php

namespace Modules\Dashboard\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Modules\Dashboard\App\Http\Requests\Profile\UpdateProfileRequest;
use Modules\Setting\Models\Country;

class ProfileController extends Controller
{
    public function edit()
    {
        $admin = auth('dashboard')->user();
        $countries = Country::query()->orderBy('name')->get(['id', 'key', 'name', 'flag']);

        return view('dashboard::profile.edit', compact('admin', 'countries'));
    }

    public function update(UpdateProfileRequest $request)
    {
        $admin = auth('dashboard')->user();
        $data = $request->validated();

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $admin->update(Arr::only($data, ['name', 'email', 'phone', 'country_code', 'password']));

        noty()->success(__('Profile updated successfully'));

        return to_route('dashboard.profile');
    }
}
