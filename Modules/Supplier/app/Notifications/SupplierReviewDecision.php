<?php

namespace Modules\Supplier\App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SupplierReviewDecision extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $status, public ?string $reason = null) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $isApproved = strtolower($this->status) === 'approved';

        $title = $isApproved ? __('Your supplier account has been approved') : __('Your supplier account has been rejected');

        $lines = [
            $isApproved
                ? __('We are pleased to inform you that your supplier account has been approved by the administration.')
                : __('We regret to inform you that your supplier account has been rejected by the administration.'),
        ];

        if (! $isApproved && $this->reason) {
            $lines[] = __('Rejection Reason: :reason', ['reason' => $this->reason]);
        }

        $lines[] = __('If you have any questions, please reply to this email.');

        return (new MailMessage)
            ->subject($title)
            ->markdown('supplier::emails.status', [
                'title' => $title,
                'name' => $notifiable->name,
                'lines' => $lines,
                'brand' => 'Smartegg',
                'logo' => asset('supplier/images/logo.png'),
            ]);
    }
}
