<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;

class WhatsappChannel
{
    /**
     * Send the given notification.
     */
    public function send(object $notifiable, Notification $notification): void
    {
        $message = $notification->toWhatsapp($notifiable);

        // Send notification to the $notifiable instance...
        // Here Http To Call WhatsApp
    }
}
