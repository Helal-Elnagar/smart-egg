<?php

namespace Modules\Supplier\App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SupplierStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public ?string $reviewStatus = null, public ?bool $isActive = null) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $title = __('Your supplier account status has been updated');
        $lines = [__('We are notifying you that your account status was updated by the administration.')];

        return (new MailMessage)
            ->subject($title)
            ->markdown('supplier::emails.status', [
                'title' => $title,
                'name' => $notifiable->name,
                'lines' => $lines,
                'brand' => 'Smartegg',
            ]);
    }
}
