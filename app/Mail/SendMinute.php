<?php

namespace App\Mail;

use App\Models\Director\BoardMember;
use App\Models\Director\Minute;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Storage;

class SendMinute extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    protected $boardMember;

    protected $minute;

    public function __construct(Minute $minute, BoardMember $boardMember)
    {
        $this->boardMember = $boardMember;
        $this->minute = $minute;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Send Minute',
        );
    }

    /**
     * Get the message content definition.
     */
    // public function content(): Content
    // {
    //     return new Content(
    //         markdown: 'mail.minutes.send-minute',
    //     );
    // }

    public function content(): Content
    {
        return (new Content)->with(
            'member',
            $this->boardMember
        )->markdown('mail.minutes.send-minute');
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        if ($this->minute->currentMedia) {
            $path = $this->minute->currentMedia->path;

            return [
                Attachment::fromPath(Storage::path($path))
                    ->as('minute.pdf')
                    ->withMime('application/pdf'),
            ];
        }

        return [];
    }
}
