<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminResetPasswordOtp extends Notification
{
    use Queueable;

    public function __construct(public $otp) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $title = 'رمز التحقق لإعادة تعيين كلمة المرور';

        $lines = [
            'مرحباً!',
            'رمز التحقق الخاص بك هو: '.$this->otp->otp,
            'ينتهي الرمز خلال 5 دقائق.',
            'إذا لم تطلب إعادة تعيين كلمة المرور، يمكنك تجاهل هذه الرسالة.',
        ];

        return (new MailMessage)
            ->subject($title)
            ->markdown('supplier::emails.status', [
                'title' => $title,
                'name' => $notifiable->name ?? '',
                'lines' => $lines,
                'brand' => 'Smartegg',
                'logo' => asset('supplier/images/logo.png'),
            ]);
    }
}
