<?php

namespace App\Notifications;

use App\Models\Event;
use App\Models\Rsvp;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewRsvpReceivedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Event $event,
        public Rsvp $rsvp
    ) {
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
        $statusText = $this->rsvp->isAttending()
            ? 'Joyfully Accepts / সাদরে গ্রহণ করছি'
            : 'Regretfully Declines / অপারগতা প্রকাশ করছি';

        $mail = (new MailMessage)
            ->subject("🎟️ New RSVP for {$this->event->title}: {$this->rsvp->guest_name}")
            ->greeting("Hello {$notifiable->name}!")
            ->line("A new guest response has been submitted for your celebration \"{$this->event->title}\".")
            ->line("Guest Name: {$this->rsvp->guest_name}")
            ->line("Attendance: {$statusText}");

        if ($this->rsvp->isAttending()) {
            $mail->line("Party Headcount: {$this->rsvp->total_headcount} guest(s)");
        }

        if (! empty($this->rsvp->dietary_notes)) {
            $mail->line("Dietary Notes / Wishes: {$this->rsvp->dietary_notes}");
        }

        $dashboardUrl = route('studio.rsvps.index', $this->event->slug);

        return $mail->action('View RSVP Manager', $dashboardUrl)
            ->line('Headcount statistics and CSV export are available inside your Studio.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'event_id' => $this->event->id,
            'event_title' => $this->event->title,
            'rsvp_id' => $this->rsvp->id,
            'guest_name' => $this->rsvp->guest_name,
            'attendance_status' => $this->rsvp->attendance_status,
            'total_headcount' => $this->rsvp->total_headcount,
            'dietary_notes' => $this->rsvp->dietary_notes,
        ];
    }
}
