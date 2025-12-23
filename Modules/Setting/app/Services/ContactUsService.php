<?php

namespace Modules\Setting\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Modules\Setting\Models\ContactUs;

class ContactUsService
{
    public function store(array $data)
    {
        if (Auth::check()) {
            $user = Auth::user();
            
            // Handle User model
            if (isset($user->name)) {
                $data['name'] = $user->name;
            }
            // Handle Store model (uses full_name)
            elseif (isset($user->full_name)) {
                $data['name'] = $user->full_name;
            }

            $data['email'] = $user->email;
            
            // Handle Phone (User: phone, Store: mobile_number)
            if (isset($user->phone)) {
                $data['phone'] = $user->phone;
            } elseif (isset($user->mobile_number)) {
                $data['phone'] = $user->mobile_number;
            }

            // Only set user_id if it's a User model (to avoid FK constraint failure)
            if ($user instanceof \App\Models\User) {
                $data['user_id'] = $user->id;
            }
        }

        // Map message_text to message
        if (isset($data['message_text'])) {
            $data['message'] = $data['message_text'];
            unset($data['message_text']);
        }

        $contactUs = ContactUs::create($data);

        Log::info('Contact Us message submitted', [
            'id' => $contactUs->id,
            'type' => $contactUs->message_type,
            'user_id' => $contactUs->user_id,
            'ip' => request()->ip(),
        ]);

        return $contactUs;
    }
}
