<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\DeviceToken;
use App\Models\User;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FirebaseNotification;

echo "=== Firebase Push Notification Debug Tool ===\n\n";

// Step 1: Check credentials file
echo "1. Checking Firebase credentials file...\n";
$credentialsPath = base_path(config('firebase.credentials'));
echo "   Path: {$credentialsPath}\n";

if (!file_exists($credentialsPath)) {
    echo "   ❌ ERROR: Credentials file NOT FOUND!\n";
    exit(1);
}
echo "   ✅ Credentials file exists\n";
echo "   Size: " . filesize($credentialsPath) . " bytes\n\n";

// Step 2: Validate JSON
echo "2. Validating credentials JSON...\n";
$credentialsContent = file_get_contents($credentialsPath);
$credentialsData = json_decode($credentialsContent, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    echo "   ❌ ERROR: Invalid JSON - " . json_last_error_msg() . "\n";
    exit(1);
}
echo "   ✅ Valid JSON\n";
echo "   Project ID: " . ($credentialsData['project_id'] ?? 'N/A') . "\n";
echo "   Client Email: " . ($credentialsData['client_email'] ?? 'N/A') . "\n\n";

// Step 3: Check device tokens in database
echo "3. Checking device tokens in database...\n";
$tokens = DeviceToken::with('tokenable')->get();
echo "   Total tokens: {$tokens->count()}\n\n";

if ($tokens->isEmpty()) {
    echo "   ❌ WARNING: No device tokens found in database!\n";
    echo "   Please register a device token first.\n\n";
} else {
    foreach ($tokens as $token) {
        echo "   Token #{$token->id}:\n";
        echo "   - Token: " . substr($token->token, 0, 60) . "...\n";
        echo "   - Platform: " . ($token->platform ?? 'N/A') . "\n";
        echo "   - User: " . ($token->tokenable ? $token->tokenable->name . " (ID: {$token->tokenable->id})" : 'N/A') . "\n";
        echo "   - Last Used: " . ($token->last_used_at ?? 'Never') . "\n";
        echo "   ---\n";
    }
    echo "\n";
}

// Step 4: Test Firebase connection
echo "4. Testing Firebase connection...\n";
try {
    $factory = new Factory();
    $messaging = $factory
        ->withServiceAccount($credentialsPath)
        ->createMessaging();
    echo "   ✅ Firebase connection successful\n\n";
} catch (\Throwable $e) {
    echo "   ❌ ERROR: Failed to connect to Firebase\n";
    echo "   Error: " . $e->getMessage() . "\n";
    exit(1);
}

// Step 5: Send test notification
if ($tokens->isNotEmpty()) {
    echo "5. Sending test notification...\n";
    
    $testToken = $tokens->first()->token;
    echo "   Using token: " . substr($testToken, 0, 60) . "...\n";
    
    try {
        $message = CloudMessage::new()
            ->withNotification(FirebaseNotification::create(
                'Test Notification',
                'This is a test message from Tasawk Dashboard'
            ))
            ->withData([
                'title_en' => 'Test Notification',
                'title_ar' => 'إشعار تجريبي',
                'message_en' => 'This is a test message from Tasawk Dashboard',
                'message_ar' => 'هذه رسالة تجريبية من لوحة تحكم تسوق',
                'test' => 'true',
            ])
            ->withTarget('token', $testToken);
        
        $result = $messaging->send($message);

        echo "   ✅ Notification sent successfully!\n";
        if (is_array($result)) {
            echo "   Result: " . json_encode($result) . "\n\n";
        } else {
            echo "   Message sent to Firebase\n\n";
        }
        
    } catch (\Kreait\Firebase\Exception\Messaging\InvalidMessage $e) {
        echo "   ❌ ERROR: Invalid message format\n";
        echo "   Error: " . $e->getMessage() . "\n";
        echo "   Details: " . json_encode($e->errors(), JSON_PRETTY_PRINT) . "\n\n";
    } catch (\Kreait\Firebase\Exception\Messaging\NotFound $e) {
        echo "   ❌ ERROR: Token not found or invalid\n";
        echo "   Error: " . $e->getMessage() . "\n";
        echo "   This usually means:\n";
        echo "   - The token is expired or invalid\n";
        echo "   - The token belongs to a different Firebase project\n";
        echo "   - The app was uninstalled from the device\n\n";
    } catch (\Throwable $e) {
        echo "   ❌ ERROR: Failed to send notification\n";
        echo "   Error: " . $e->getMessage() . "\n";
        echo "   Type: " . get_class($e) . "\n\n";
    }
} else {
    echo "5. Skipping test notification (no tokens available)\n\n";
}

echo "=== Debug Complete ===\n";

