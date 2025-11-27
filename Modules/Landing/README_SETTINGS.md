# Landing Page Settings System

## Overview
Complete landing page customization system with key-value storage and media library integration.

## Features

### 1. Hero Section
- **Main Title** (Arabic & English)
- **Second Title** (Arabic & English)
- **Hero Image** (uploadable via media library)

### 2. Features Section
- **Section Title** (Arabic & English)
- **Section Subtitle** (Arabic & English)
- **Features Image** (uploadable via media library)
- **Features Items** (up to 6 items):
  - Icon (Font Awesome class)
  - Title (Arabic & English)

### 3. Stats/Items Section
- **Stats Items** (up to 4 items):
  - Icon (Font Awesome class)
  - Title (Arabic & English)

### 4. Color Customization
- Primary Color
- Secondary Color
- Accent Color
- Text Color
- Background Color

## Database Structure

**Table:** `landing_settings`
- `id` - Primary key
- `key` - Setting key (unique)
- `value` - Setting value (text/json)
- `type` - Setting type (text, json, color, image)
- `timestamps`

## Model: LandingSetting

**Location:** `Modules/Landing/app/Models/LandingSetting.php`

**Traits Used:**
- `HasAutoMedia` - Automatic media handling from requests

**Key Methods:**
```php
// Get setting value
LandingSetting::get('hero_main_title', $default);

// Set setting value
LandingSetting::set('primary_color', '#6366f1', 'color');

// Get all settings as array
LandingSetting::getAllSettings();
```

## Routes

**Dashboard Routes:**
- `GET /tasawk/landing-settings` - Edit landing settings
- `PUT /tasawk/landing-settings` - Update landing settings

## Controller

**Location:** `Modules/Landing/app/Http/Controllers/LandingSettingController.php`

**Methods:**
- `edit()` - Show settings form
- `update(LandingSettingRequest $request)` - Save settings

## Views

**Dashboard View:** `Modules/Landing/resources/views/settings/edit.blade.php`

**Landing Page Views Updated:**
- `partials/main.blade.php` - Hero section
- `partials/features.blade.php` - Features section
- `partials/items.blade.php` - Stats items

## Seeder

**Location:** `Modules/Landing/database/seeders/LandingSettingSeeder.php`

**Run Seeder:**
```bash
php artisan db:seed --class="Modules\Landing\Database\Seeders\LandingSettingSeeder"
```

## Usage in Views

```blade
{{-- Get translated text --}}
{{ $settings['hero_main_title'][app()->getLocale()] ?? 'Default' }}

{{-- Get color --}}
<div style="background-color: {{ $settings['primary_color'] ?? '#6366f1' }}">

{{-- Get image --}}
@php
  $heroImage = \Modules\Landing\App\Models\LandingSetting::where('key', 'hero_image')->first();
  $heroImageUrl = $heroImage?->getFirstMediaUrl('hero_image') ?: asset('default.png');
@endphp
<img src="{{ $heroImageUrl }}" alt="Hero">

{{-- Loop through items --}}
@foreach($settings['features_items'] ?? [] as $item)
  <i class="fa-light {{ $item['icon'] }}"></i>
  <h4>{{ $item['title'][app()->getLocale()] }}</h4>
@endforeach
```

## Access Dashboard

Navigate to: `/tasawk/landing-settings`

## Default Settings

All default settings are seeded with Arabic and English translations:
- Hero titles and descriptions
- 6 feature items with icons
- 4 stats items with icons
- 5 color values

## Image Upload

Images are handled automatically via `HasAutoMedia` trait:
- Upload via form
- Stored in media library
- Fallback to default images if not uploaded

## Validation

All inputs are validated via `LandingSettingRequest`:
- Text fields: max 255-500 characters
- Images: max 2MB, image formats only
- Colors: hex format (#RRGGBB)
- Arrays: proper structure for items

## Notes

- Settings are stored as key-value pairs for flexibility
- JSON values are automatically encoded/decoded
- Images use Spatie Media Library
- All text fields support Arabic and English
- Font Awesome icons (use class names like `fa-user-plus`)
