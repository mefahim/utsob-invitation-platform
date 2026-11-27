<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountApprovedNotification extends Notification
{
    use Queueable;

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('🎉 Welcome to UTSOB — Your Creator Account has been Approved!')
            ->greeting("Hello {$notifiable->name}!")
            ->line('Congratulations! Your application to access the UTSOB Celebration Studio has been reviewed and approved by our governance team.')
            ->line('You can now sign in to your dashboard and design your interactive milestone celebration invitations completely free of charge.')
            ->action('Open Creation Studio', url('/dashboard'))
            ->line('Thank you for choosing UTSOB to celebrate life\'s most cherished moments.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Creator Account Approved',
            'message' => 'Your creator registration has been approved. You can now design and publish celebrations.',
            'action_url' => url('/dashboard'),
        ];
    }
}
