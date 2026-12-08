<?php

namespace App\Livewire\CreditNotes;

use App\Models\CreditNote;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Component;

class ViewCreditNote extends Component
{
    public ?CreditNote $creditNote;

    public function mount($id)
    {
        $this->creditNote = CreditNote::findOrFail($id);
    }

    public function render()
    {
        return view('livewire.credit-notes.view-credit-note');
    }

    public function printCreditNote($id)
    {
        $invoice = Invoice::where('id', $this->creditNote->invoice_id)->first();

        $pdfContent = Pdf::loadView('livewire.printables.credit_note', [
            'creditNote' => $this->creditNote,
            'invoice' => $invoice,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'CreditNote'.$this->creditNote->id.'.pdf'
        );
    }
}
