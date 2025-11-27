<?php

namespace Modules\Landing\App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
    ];

    protected $casts = [
        'value' => 'string',
    ];

    /**
     * Get setting value by key
     */
    public static function get(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();

        if (! $setting) {
            return $default;
        }

        if ($setting->type === 'json') {
            return json_decode($setting->value, true);
        }

        if ($setting->type === 'image') {
            return $setting->value ? asset('storage/'.$setting->value) : $default;
        }

        return $setting->value ?? $default;
    }

    /**
     * Set setting value by key
     */
    public static function set(string $key, $value, string $type = 'text'): self
    {
        if ($type === 'json' && is_array($value)) {
            $value = json_encode($value, JSON_UNESCAPED_UNICODE);
        }

        return static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'type' => $type,
            ]
        );
    }

    /**
     * Get all settings as key-value array
     */
    public static function getAllSettings(): array
    {
        $settings = static::query()->get();
        $result = [];

        foreach ($settings as $setting) {
            if ($setting->type === 'json') {
                $result[$setting->key] = json_decode($setting->value, true);
            } elseif ($setting->type === 'image') {
                $result[$setting->key] = $setting->value ? asset('storage/'.$setting->value) : null;
            } else {
                $result[$setting->key] = $setting->value;
            }
        }

        return $result;
    }
}
