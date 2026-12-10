<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class FacultyPasswordResetNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly string $token) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        return (new MailMessage)
            ->subject('Set up your Northstar Institute faculty account')
            ->greeting('Welcome to the Northstar Institute Faculty Portal')
            ->line('An administrator created a faculty account for you.')
            ->line('Use the button below to create your password and sign in to manage your profile.')
            ->action('Create your password', $url)
            ->line('For your security, this link will expire soon.')
            ->line('If you were not expecting this email, you can safely ignore it.');
    }
}
