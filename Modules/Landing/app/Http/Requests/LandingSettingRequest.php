<?php

namespace Modules\Landing\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LandingSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Hero Section
            'hero_main_title' => ['nullable', 'array'],
            'hero_main_title.ar' => ['nullable', 'string', 'max:255'],
            'hero_main_title.en' => ['nullable', 'string', 'max:255'],
            'hero_second_title' => ['nullable', 'array'],
            'hero_second_title.ar' => ['nullable', 'string', 'max:500'],
            'hero_second_title.en' => ['nullable', 'string', 'max:500'],
            'hero_image' => ['nullable', 'image', 'max:2048'],
            'download_image' => ['nullable', 'image', 'max:2048'],

            // Features Section
            'features_section_title' => ['nullable', 'array'],
            'features_section_title.ar' => ['nullable', 'string', 'max:255'],
            'features_section_title.en' => ['nullable', 'string', 'max:255'],
            'features_section_subtitle' => ['nullable', 'array'],
            'features_section_subtitle.ar' => ['nullable', 'string', 'max:500'],
            'features_section_subtitle.en' => ['nullable', 'string', 'max:500'],
            'features_image' => ['nullable', 'image', 'max:2048'],

            // Features Items
            'features_items' => ['nullable', 'array'],
            'features_items.*.icon' => ['nullable', 'string', 'max:100'],
            'features_items.*.title' => ['nullable', 'array'],
            'features_items.*.title.ar' => ['nullable', 'string', 'max:255'],
            'features_items.*.title.en' => ['nullable', 'string', 'max:255'],

            // Stats Items
            'stats_items' => ['nullable', 'array'],
            'stats_items.*.icon' => ['nullable', 'string', 'max:100'],
            'stats_items.*.title' => ['nullable', 'array'],
            'stats_items.*.title.ar' => ['nullable', 'string', 'max:255'],
            'stats_items.*.title.en' => ['nullable', 'string', 'max:255'],

            // Colors
            'primary_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'text_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'background_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],

            // Screens Section
            'screens_section_title' => ['nullable', 'array'],
            'screens_section_title.ar' => ['nullable', 'string', 'max:255'],
            'screens_section_title.en' => ['nullable', 'string', 'max:255'],
            'screen_images' => ['nullable', 'array'],
            'screen_images.*' => ['image', 'max:2048'],
            'delete_screen_images' => ['nullable', 'array'],
            'delete_screen_images.*' => ['integer'],
        ];
    }

    public function attributes(): array
    {
        return [
            'hero_main_title.ar' => __('Hero Main Title (Arabic)'),
            'hero_main_title.en' => __('Hero Main Title (English)'),
            'hero_second_title.ar' => __('Hero Second Title (Arabic)'),
            'hero_second_title.en' => __('Hero Second Title (English)'),
            'hero_image' => __('Hero Image'),
            'features_section_title.ar' => __('Features Section Title (Arabic)'),
            'features_section_title.en' => __('Features Section Title (English)'),
            'features_section_subtitle.ar' => __('Features Section Subtitle (Arabic)'),
            'features_section_subtitle.en' => __('Features Section Subtitle (English)'),
            'features_image' => __('Features Image'),
            'primary_color' => __('Primary Color'),
            'secondary_color' => __('Secondary Color'),
            'accent_color' => __('Accent Color'),
            'text_color' => __('Text Color'),
            'background_color' => __('Background Color'),
        ];
    }
}
