<?php

namespace App\Mail;

use App\Models\PayrollData;
use Dompdf\Dompdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendPayslip extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public PayrollData $payslip)
    {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Payslip for {$this->payslip->employee_name} - {$this->payslip->month} {$this->payslip->year}",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.payslips.send-payslip',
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
            Attachment::fromData(fn () => $pdfContent, 'Payslip.pdf')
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
        $html = view('livewire.printables.salary-view', ['salary' => $this->payslip])->render();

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
