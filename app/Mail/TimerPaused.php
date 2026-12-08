<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TimerPaused extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    protected $timeEntry;

    public function __construct($timeEntry)
    {
        $this->timeEntry = $timeEntry;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Timer Paused');
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return (new Content)->with(
            'time_entry',
            $this->timeEntry
        )->markdown('mail.timesheet.timer-paused');
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
