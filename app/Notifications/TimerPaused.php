<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TimerPaused extends Notification
{
    use Queueable;

    public $timeEntryId;

    /**
     * Create a new notification instance.
     *
     * @param  int  $timeEntryId
     */
    public function __construct($timeEntryId)
    {
        $this->timeEntryId = $timeEntryId;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'data' => 'Timer for Entry No : '.$this->timeEntryId.' has been paused',
        ];
    }
}
