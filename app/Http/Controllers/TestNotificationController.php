<?php

namespace App\Http\Controllers;

use App\Models\DeviceToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FirebaseNotification;

class TestNotificationController extends Controller
{
    /**
     * Show the test notification page
     */
    public function index(): View
    {
        $tokens = DeviceToken::with('tokenable')->latest()->get();

        return view('test-notification', compact('tokens'));
    }

    /**
     * Send a test notification to a specific token
     */
    public function send(Request $request): JsonResponse
    {
        $request->validate([
            'token' => 'required|string',
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'message_en' => 'required|string',
            'message_ar' => 'required|string',
        ]);

        try {
            // Find the user associated with this token
            $deviceToken = DeviceToken::where('token', $request->token)->first();

            if ($deviceToken && $deviceToken->tokenable) {
                // Send notification to the user (saves to database automatically)
                $deviceToken->tokenable->notify(new \Modules\Notification\Notifications\PushNotificationMessage(
                    titleAr: $request->title_ar,
                    titleEn: $request->title_en,
                    messageAr: $request->message_ar,
                    messageEn: $request->message_en,
                    to: null,
                    tokens: [$request->token],
                    type: 'test',
                    additionalData: [
                        'sent_from' => 'test_page',
                        'timestamp' => now()->toIso8601String(),
                    ]
                ));

                return response()->json([
                    'success' => true,
                    'message' => 'Notification sent successfully and saved to database',
                    'saved_to_database' => true,
                ]);
            }

            // If no user found, send directly via Firebase (won't save to database)
            // Get Firebase credentials from settings
            $serviceAccountJson = setting('firebase_service_account_json');
            
            $factory = new Factory;

            if ($serviceAccountJson) {
                $decoded = json_decode($serviceAccountJson, true);
                if (json_last_error() === JSON_ERROR_NONE && isset($decoded['project_id'])) {
                    $factory = $factory->withServiceAccount($decoded);
                } else {
                    \Log::error('Invalid Firebase service account JSON in settings for test notification');
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid Firebase service account JSON in settings',
                    ], 500);
                }
            } else {
                \Log::error('Firebase service account JSON not found in settings for test notification');
                return response()->json([
                    'success' => false,
                    'message' => 'Firebase service account JSON not found in settings',
                ], 500);
            }

            // Initialize Firebase Messaging
            $messaging = $factory->createMessaging();

            // Build the notification message
            $message = CloudMessage::new()
                ->withNotification(FirebaseNotification::create(
                    $request->title_en,
                    $request->message_en
                ))
                ->withData([
                    'title_en' => $request->title_en,
                    'title_ar' => $request->title_ar,
                    'message_en' => $request->message_en,
                    'message_ar' => $request->message_ar,
                    'type' => 'test',
                    'timestamp' => now()->toIso8601String(),
                ])
                ->withTarget('token', $request->token);

            // Send the notification
            $result = $messaging->send($message);

            // Log the result
            \Log::info('Test notification sent', [
                'token' => substr($request->token, 0, 50).'...',
                'result' => $result,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Notification sent successfully (not saved to database - no user found for this token)',
                'message_id' => is_array($result) ? ($result['name'] ?? null) : null,
                'saved_to_database' => false,
                'result' => $result,
            ]);

        } catch (\Kreait\Firebase\Exception\Messaging\InvalidMessage $e) {
            \Log::error('Invalid Firebase message', [
                'error' => $e->getMessage(),
                'errors' => $e->errors(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Invalid message format: '.$e->getMessage(),
                'errors' => $e->errors(),
            ], 400);

        } catch (\Kreait\Firebase\Exception\Messaging\NotFound $e) {
            \Log::error('Firebase token not found', [
                'error' => $e->getMessage(),
                'token' => substr($request->token, 0, 50).'...',
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Token not found or invalid. The token may be expired, belong to a different Firebase project, or the app was uninstalled.',
            ], 404);

        } catch (\Throwable $e) {
            \Log::error('Failed to send test notification', [
                'error' => $e->getMessage(),
                'type' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to send notification: '.$e->getMessage(),
                'error_type' => get_class($e),
            ], 500);
        }
    }
}
