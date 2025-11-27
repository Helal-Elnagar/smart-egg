<?php

use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Auth\ResetPasswordController;
use App\Http\Controllers\Api\CountryController;
use App\Http\Controllers\Api\ProfileController;
use App\Models\DeviceToken;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public endpoint to save device tokens for testing
Route::post('/device-tokens', function (Request $request) {
    $validated = $request->validate([
        'token' => 'required|string',
        'platform' => 'nullable|string',
    ]);

    // For testing, we'll use the first user or create a test user
    $user = User::first();

    if (!$user) {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'type' => 'client',
        ]);
    }

    // Check if token already exists
    $existingToken = DeviceToken::where('token', $validated['token'])->first();

    if ($existingToken) {
        $existingToken->update([
            'platform' => $validated['platform'] ?? 'web',
            'last_used_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Token updated successfully',
            'token' => $existingToken
        ]);
    }

    // Create new token
    $deviceToken = $user->deviceTokens()->create([
        'token' => $validated['token'],
        'platform' => $validated['platform'] ?? 'web',
        'last_used_at' => now(),
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Token saved successfully',
        'token' => $deviceToken
    ]);
});
