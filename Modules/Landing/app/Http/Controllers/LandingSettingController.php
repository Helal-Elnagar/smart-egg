<?php

namespace Modules\Landing\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Landing\App\Http\Requests\LandingSettingRequest;
use Modules\Landing\App\Models\LandingSetting;

class LandingSettingController extends Controller
{
    public function edit()
    {
        $settings = LandingSetting::getAllSettings();

        // Get hero image
        $heroImage = LandingSetting::get('hero_image');

        // Get features image
        $featuresImage = LandingSetting::get('features_image');

        // Get download image
        $downloadImage = LandingSetting::get('download_image');

        // Get screen images
        $screenImages = \Modules\Landing\App\Models\ScreenImage::orderBy('sort_order')->get();

        return view('landing::settings.edit', compact('settings', 'heroImage', 'featuresImage', 'downloadImage', 'screenImages'));
    }

    public function update(LandingSettingRequest $request)
    {
        $data = $request->validated();

        // Handle image uploads
        if ($request->hasFile('hero_image') || $request->hasFile('features_image') || $request->hasFile('download_image')) {
            $fileFields = ['hero_image', 'features_image', 'download_image'];
            foreach ($fileFields as $field) {
                if ($request->hasFile($field)) {
                    $file = $request->file($field);
                    $path = $file->store('landing', 'public');
                    $data[$field] = $path;
                }
            }
        }

        // Handle screen images upload
        if ($request->hasFile('screen_images')) {
            foreach ($request->file('screen_images') as $index => $file) {
                $path = $file->store('landing/screens', 'public');
                \Modules\Landing\App\Models\ScreenImage::create([
                    'image' => $path,
                    'sort_order' => $index,
                ]);
            }
        }

        // Handle screen images deletion
        if ($request->has('delete_screen_images')) {
            $deleteIds = $request->input('delete_screen_images', []);
            \Modules\Landing\App\Models\ScreenImage::whereIn('id', $deleteIds)->delete();
        }

        // Update all settings
        foreach ($data as $key => $value) {
            if (in_array($key, ['screen_images', 'delete_screen_images'])) {
                continue;
            }

            $type = 'text';
            if (str_contains($key, '_color')) {
                $type = 'color';
            } elseif (in_array($key, ['hero_image', 'features_image', 'download_image'])) {
                $type = 'image';
            } elseif (is_array($value)) {
                $type = 'json';
            }

            LandingSetting::set($key, $value, $type);
        }

        noty()->success(__('Landing settings updated successfully'));

        return redirect()->back();
    }
}
