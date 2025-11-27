<?php

use Illuminate\Support\Facades\Cache;

if (! function_exists('setting')) {
    /**
     * Get a setting value by key
     *
     * @param  string  $key  The setting key
     * @param  mixed  $default  Default value if setting not found
     * @return mixed
     */
    function setting($key, $default = null)
    {
        // Cache settings for 1 hour to reduce database queries
        $settings = Cache::remember('app_settings', 3600, function () {
            return \Modules\Setting\Models\Setting::all()->pluck('value', 'key')->toArray();
        });

        return $settings[$key] ?? $default;
    }
}

if (! function_exists('get_image_setting')) {
    /**
     * Get an image setting URL by key
     *
     * @param  string  $key  The setting key
     * @param  string|null  $default  Default image path
     * @return string|null
     */
    function get_image_setting($key, $default = null)
    {
        $setting = \Modules\Setting\Models\Setting::where('key', $key)->first();

        if ($setting && $setting->value) {
            return asset('storage/'.$setting->value);
        }

        return $default ? asset($default) : null;
    }
}

if (! function_exists('clear_settings_cache')) {
    /**
     * Clear the settings cache
     * Call this after updating settings
     *
     * @return void
     */
    function clear_settings_cache()
    {
        Cache::forget('app_settings');
    }
}

if (! function_exists('toggleBooleanView')) {
    /**
     * Generate a toggle switch for boolean fields
     *
     * @param  mixed  $model  The model instance
     * @param  string  $url  The URL to call when toggling
     * @param  string  $field  The field name to toggle (default: 'is_active')
     * @param  int  $openValue  The value considered as "on" (default: 1)
     * @return string
     */
    function toggleBooleanView($model, $url, $field = 'is_active', $openValue = 1)
    {
        return view('dashboard::components.toggle-boolean', [
            'model' => $model,
            'url' => $url,
            'field' => $field,
            'openValue' => $openValue,
        ])->render();
    }
}

if (! function_exists('toggleBoolean')) {
    /**
     * Toggle a boolean field on a model
     *
     * @param  mixed  $model  The model instance
     * @param  string  $field  The field name to toggle
     * @return bool
     */
    function toggleBoolean($model, $field)
    {
        $model->$field = ! $model->$field;

        return $model->save();
    }
}
