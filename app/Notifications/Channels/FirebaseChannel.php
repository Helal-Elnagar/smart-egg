<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FirebaseNotification;
use Kreait\Firebase\Messaging\SendReport;
use App\Models\DeviceToken;

class FirebaseChannel
{
    public function __construct(public Factory $factory) {}

    /**
     * Send the given notification via Firebase Cloud Messaging using Kreait.
     */
    public function send(object $notifiable, Notification $notification): void
    {
        if (! method_exists($notification, 'toFirebase')) {
            return; // Notification does not support Firebase
        }

        $message = $notification->toFirebase($notifiable);

        // Get Firebase credentials from settings or fallback to config/file
        $serviceAccountJson = $this->getFirebaseCredentials();

        if (! $serviceAccountJson) {
            \Log::error('Firebase credentials not found in settings or config file');

            return;
        }

        $messaging = $this->factory
            ->withServiceAccount($serviceAccountJson)
            ->createMessaging();

        $cloudMessage = CloudMessage::new()
            ->withNotification(FirebaseNotification::create(
                $message['title'] ?? null,
                $message['body'] ?? null,
            ))
            ->withData($message['data'] ?? []);

        try {
            // Support sending to topic, single token, or multiple tokens
            if (isset($message['topic'])) {
                $cloudMessage = $cloudMessage->withTarget('topic', $message['topic']);
                $result = $messaging->send($cloudMessage);
                \Log::info('Firebase notification sent to topic', ['topic' => $message['topic'], 'result' => $result]);

                return;
            }

            if (isset($message['token'])) {
                $cloudMessage = $cloudMessage->withTarget('token', $message['token']);
                $result = $messaging->send($cloudMessage);
                \Log::info('Firebase notification sent to token', ['token' => substr($message['token'], 0, 50).'...', 'result' => $result]);

                return;
            }

            if (isset($message['tokens']) && is_array($message['tokens']) && $message['tokens'] !== []) {
                $result = $messaging->sendMulticast($cloudMessage, $message['tokens']);
                \Log::info('Firebase notification sent to multicast', [
                    'count' => count($message['tokens']),
                    'success_count' => $result->successes()->count(),
                    'failure_count' => $result->failures()->count(),
                ]);

                if ($result->failures()->count() > 0) {
                    $details = [];
                    foreach ($result->failures()->getItems() as $failure) {
                        if ($failure instanceof SendReport) {
                            $token = $failure->target()->value();
                            $error = $failure->error();
                            $msg = $error ? $error->getMessage() : 'unknown error';
                            $details[] = [
                                'token' => substr($token, 0, 64).'...',
                                'message' => $msg,
                            ];

                            if (is_string($msg) && (str_contains($msg, 'invalid-registration-token') || str_contains($msg, 'registration-token-not-registered'))) {
                                try {
                                    DeviceToken::where('token', $token)->delete();
                                } catch (\Throwable $e) {
                                }
                            }
                        }
                    }

                    \Log::warning('Firebase multicast failures', ['details' => $details]);
                }

                return;
            }
        } catch (\Throwable $e) {
            \Log::error('Firebase sending failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            report($e);
        }
    }

    /**
     * Get Firebase credentials from settings or fallback to config file
     *
     * @return string|array|null Path to credentials file or array of credentials
     */
    protected function getFirebaseCredentials(): string|array|null
    {
        // Try to get service account JSON from settings
        $serviceAccountJson = setting('firebase_service_account_json');

        if ($serviceAccountJson) {
            // Validate JSON
            $decoded = json_decode($serviceAccountJson, true);

            if (json_last_error() === JSON_ERROR_NONE && isset($decoded['project_id'])) {
                \Log::info('Using Firebase credentials from settings');

                return $decoded; // Return as array for Kreait
            }

            \Log::warning('Invalid Firebase service account JSON in settings');
        } else {
            \Log::warning('Firebase service account JSON not found in settings');
        }

        return null;
    }
}
