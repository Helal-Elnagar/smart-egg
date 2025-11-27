<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminResetPasswordOtp extends Notification
{
    use Queueable;

    public function __construct(public $otp)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('رمز التحقق لإعادة تعيين كلمة المرور')
            ->greeting('مرحباً!')
            ->line('رمز التحقق الخاص بك هو: ' . $this->otp->otp)
            ->line('ينتهي الرمز خلال 5 دقائق.')
            ->line('إذا لم تطلب إعادة تعيين كلمة المرور، يمكنك تجاهل هذه الرسالة.');
    }
}