<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\DeviceToken;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FirebaseNotification;

echo "=== Firebase Token Validation Tool ===\n\n";

$serviceAccountJson = setting('firebase_service_account_json');
if (!$serviceAccountJson) {
    echo "❌ Error: Firebase service account JSON not found in settings.\n";
    exit(1);
}

$credentialsData = json_decode($serviceAccountJson, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo "❌ Error: Invalid JSON in settings - " . json_last_error_msg() . "\n";
    exit(1);
}

echo "Firebase Project Configuration:\n";
echo "- Project ID: " . ($credentialsData['project_id'] ?? 'N/A') . "\n";
echo "- Client Email: " . ($credentialsData['client_email'] ?? 'N/A') . "\n";
echo "- Private Key ID: " . substr($credentialsData['private_key_id'] ?? 'N/A', 0, 20) . "...\n\n";

// Get token from database
$token = DeviceToken::first();

if (!$token) {
    echo "❌ No device tokens found in database.\n";
    echo "\nTo register a device token:\n";
    echo "1. Visit: " . url('/device-token') . "\n";
    echo "2. Click 'Get Token' button\n";
    echo "3. Allow notification permissions\n";
    echo "4. Copy the token and save it via API\n";
    exit(1);
}

echo "Device Token Information:\n";
echo "- Token (first 80 chars): " . substr($token->token, 0, 80) . "...\n";
echo "- Platform: " . ($token->platform ?? 'Not specified') . "\n";
echo "- User: " . ($token->tokenable ? $token->tokenable->name : 'N/A') . "\n";
echo "- Last Used: " . ($token->last_used_at ?? 'Never') . "\n\n";

// Analyze token format
echo "Token Analysis:\n";
if (strpos($token->token, ':') !== false) {
    $parts = explode(':', $token->token);
    echo "- Format: FCM Token (contains ':')\n";
    echo "- Parts: " . count($parts) . "\n";
    echo "- First part length: " . strlen($parts[0]) . " chars\n";
    echo "- Second part prefix: " . substr($parts[1] ?? '', 0, 20) . "...\n";
} else {
    echo "- Format: Unknown (no ':' separator)\n";
}
echo "\n";

// Test sending with detailed error handling
echo "Attempting to send test notification...\n\n";

try {
    $factory = new Factory();
    $messaging = $factory
        ->withServiceAccount($credentialsData)
        ->createMessaging();
    
    $message = CloudMessage::new()
        ->withNotification(FirebaseNotification::create(
            'Test from Tasawk',
            'If you see this, notifications are working! 🎉'
        ))
        ->withData([
            'title_en' => 'Test from Tasawk',
            'title_ar' => 'اختبار من تسوق',
            'message_en' => 'If you see this, notifications are working! 🎉',
            'message_ar' => 'إذا رأيت هذا، فإن الإشعارات تعمل! 🎉',
            'type' => 'test',
            'timestamp' => now()->toIso8601String(),
        ])
        ->withTarget('token', $token->token);
    
    $result = $messaging->send($message);
    
    echo "✅ SUCCESS! Notification sent to Firebase Cloud Messaging\n\n";
    echo "Response:\n";
    echo json_encode($result, JSON_PRETTY_PRINT) . "\n\n";
    
    echo "✅ The notification was successfully delivered to FCM.\n\n";
    
    echo "If you don't see the notification on your device, check:\n";
    echo "1. ✓ Is the app installed and running?\n";
    echo "2. ✓ Are notifications enabled for the app?\n";
    echo "3. ✓ Is the device connected to the internet?\n";
    echo "4. ✓ Is the app in foreground or background?\n";
    echo "5. ✓ Does the app have a Firebase message handler implemented?\n";
    echo "6. ✓ Check device notification settings and Do Not Disturb mode\n";
    echo "7. ✓ For Android: Check battery optimization settings\n";
    echo "8. ✓ For iOS: Check notification permissions in Settings\n\n";
    
    echo "Common reasons notifications don't appear:\n";
    echo "- App doesn't have onMessage/onBackgroundMessage handlers\n";
    echo "- Token was generated for a different Firebase project\n";
    echo "- App was uninstalled and reinstalled (token becomes invalid)\n";
    echo "- Notification permissions were revoked\n";
    echo "- Device is in Do Not Disturb mode\n\n";
    
} catch (\Kreait\Firebase\Exception\Messaging\InvalidMessage $e) {
    echo "❌ ERROR: Invalid message\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "Errors: " . json_encode($e->errors(), JSON_PRETTY_PRINT) . "\n\n";
    
} catch (\Kreait\Firebase\Exception\Messaging\NotFound $e) {
    echo "❌ ERROR: Token not found or invalid\n";
    echo "Message: " . $e->getMessage() . "\n\n";
    echo "This means:\n";
    echo "- The token is expired or was deleted\n";
    echo "- The token belongs to a different Firebase project\n";
    echo "- The app was uninstalled from the device\n\n";
    echo "Solution:\n";
    echo "1. Generate a new token from the device\n";
    echo "2. Make sure the token is from the same Firebase project (test-33d57)\n";
    echo "3. Update the token in the database\n\n";
    
} catch (\Throwable $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "Type: " . get_class($e) . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n\n";
}

echo "=== Validation Complete ===\n";

