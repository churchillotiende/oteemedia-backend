<?php

namespace App\Mail;

use Dompdf\Dompdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendP9Form extends Mailable
{
    use Queueable, SerializesModels;

    public $pdfContent;

    public $staff;

    public $total_tax;

    public $total_chargable_pay;

    /**
     * Create a new message instance.
     */
    public function __construct($staff, $total_chargable_pay, $total_tax)
    {
        $this->staff = $staff;
        $this->total_tax = $total_tax;
        $this->total_chargable_pay = $total_chargable_pay;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "P9 Form for {{$this->staff->name}}",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.p9s.send-p9',
        );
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
            Attachment::fromData(fn () => $pdfContent, 'P9-form.pdf')
                ->withMime('application/pdf'),
        ];
    }

    /**
     * Generate PDF content for the payslip.
     */
    private function generatePdf(): string
    {
        // Create a Dompdf instance
        $dompdf = new Dompdf;

        // Load HTML content for the payslip
        $html = view('livewire.printables.p9-form', ['staff' => $this->staff, 'total_chargable_pay' => $this->total_chargable_pay, 'total_tax' => $this->total_tax])->render();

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
