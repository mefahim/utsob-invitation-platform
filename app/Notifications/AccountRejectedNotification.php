<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountRejectedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public string $reason)
    {
    }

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
            ->subject('UTSOB Account Application Update')
            ->greeting("Hello {$notifiable->name},")
            ->line('Thank you for your interest in the UTSOB Digital Celebration Studio.')
            ->line('Following administrative review, your creator account application was not approved at this time.')
            ->line("Reason provided: {$this->reason}")
            ->line('If you believe this was an error or would like to submit updated verification details, please feel free to reach out to our team.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Account Registration Not Approved',
            'message' => 'Your registration was declined. Reason: '.$this->reason,
            'reason' => $this->reason,
        ];
    }
}
