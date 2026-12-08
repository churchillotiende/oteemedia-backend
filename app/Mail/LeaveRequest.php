<?php

namespace App\Mail;

use App\Models\Leave;
use Dompdf\Dompdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LeaveRequest extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public Leave $new_request)
    {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Leave Request',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return (new Content)->with(
            'new_request',
            $this->new_request
        )->markdown('mail.leaves.leave-request');
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    // public function attachments(): array
    // {
    //     $pdfContent = $this->generatePdf();

    //     return [
    //         Attachment::fromData(fn () => $pdfContent, 'Appraisal.pdf')
    //             ->withMime('application/pdf'),
    //     ];
    // }

    // private function generatePdf(): string
    // {
    //     // Create a Dompdf instance
    //     $dompdf = new Dompdf();

    //     // Load HTML content for the payslip
    //     $html = view('livewire.printables.appraisal', ['appraisal' => $this->new_request])->render();

    //     // Load HTML into Dompdf
    //     $dompdf->loadHtml($html);

    //     // (Optional) Set paper size and orientation
    //     $dompdf->setPaper('A4', 'portrait');

    //     // Render the HTML as PDF
    //     $dompdf->render();

    //     // Output the generated PDF as a string
    //     return $dompdf->output();
    // }
}
