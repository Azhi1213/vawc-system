<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class OTPNotification extends Notification
{
    use Queueable;

    private $otpCode;

    public function __construct($otpCode)
    {
        $this->otpCode = $otpCode;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Your Login Verification Code - VAWC System')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('You are receiving this email because a login attempt was made to your account.')
            ->line('Your verification code is:')
            ->line('**' . $this->otpCode . '**')
            ->line('This code will expire in 10 minutes.')
            ->line('If you did not attempt to log in, please ignore this email and ensure your account is secure.')
            ->salutation('Stay safe, VAWC System Team');
    }
}