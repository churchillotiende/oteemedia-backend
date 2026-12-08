<?php

namespace App\Mail;

use App\Models\Knowledgebase\Appraisals\AppraisalTemplate;
use Dompdf\Dompdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendAppraisal extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public AppraisalTemplate $appraisal) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Send Appraisal',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return (new Content)->with(
            'appraisal',
            $this->appraisal
        )->markdown('mail.appraisals.send-appraisal');
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        // Generate PDF content and attach it
        $pdfContent = $this->generatePdf();

        return [
            Attachment::fromData(fn () => $pdfContent, 'Appraisal.pdf')
                ->withMime('application/pdf'),
        ];
    }

    private function generatePdf(): string
    {
        // Create a Dompdf instance
        $dompdf = new Dompdf;

        // Load HTML content for the payslip
        $html = view('livewire.printables.appraisal', ['appraisal' => $this->appraisal])->render();

        // Load HTML into Dompdf
        $dompdf->loadHtml($html);

        // (Optional) Set paper size and orientation
        $dompdf->setPaper('A4', 'portrait');

        // Render the HTML as PDF
        $dompdf->render();

        // Output the generated PDF as a string
        return $dompdf->output();
    }
}
