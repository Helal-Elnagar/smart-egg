<?php

namespace Modules\Organiztion\App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrganizationActivationChanged extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public bool $isActive) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = $this->isActive ? __('Your account has been activated') : __('Your account has been deactivated');

        return (new MailMessage)
            ->subject($message)
            ->markdown('supplier::emails.status', [
                'title' => $message,
                'name' => $notifiable->full_name,
                'lines' => [$message],
                'brand' => 'Smartegg',
            ]);
    }
}
