<?php

namespace App\Livewire\Banking;

use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Component;

class ListPaymentVouchers extends Component
{
    public function render()
    {

        $payments = Payment::query()->paginate(10);

        return view('livewire.banking.list-payment-vouchers', compact('payments'));
    }

    public function exportPdf($paymentId)
    {
        $payment = $this->getPayment($paymentId);
        $invoice = $payment->invoice->first();

        $pdfContent = Pdf::loadView('livewire.printables.payment-voucher', [
            'payment' => $payment,
            'invoice' => $invoice,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'Invoice Payment.pdf'
        );
    }

    public function getPayment($id)
    {
        $payment = Payment::query()
            ->with('invoice.supplier')
            ->findOrFail($id);

        return $payment;
    }
}
