<?php

namespace App\Livewire\DebitNotes;

use App\Models\DebitNote;
use App\Models\Invoice;
use App\Models\LogoSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class ViewDebitNote extends Component
{
    public $clients = [];

    public $taxes = [];

    public $client_id;

    public $date;

    public $tax_type;

    public $invoice_id;

    public $tax;

    public $amount;

    public $notes;

    public $invoices = [];

    public $reference_number;

    public $user_id;

    public $debitNote;

    public $client_email;

    public $print_logo;

    public $app_logo;

    public $existing_app_logo;

    public $existing_print_logo;

    public $saved_print_logo;

    public $saved_app_logo;

    public function mount($id)
    {
        $this->debitNote = DebitNote::findOrFail($id);
        $this->client_id = $this->debitNote->client_id;
        $this->date = $this->debitNote->date;
        $this->tax_type = $this->debitNote->tax_type;
        $this->invoice_id = $this->debitNote->invoice_id;
        $this->tax = $this->debitNote->tax;
        $this->amount = $this->debitNote->amount;
        $this->notes = $this->debitNote->notes;
        $this->client_email = $this->debitNote->supplier?->email;

        $this->existing_print_logo = LogoSetting::where('name', 'Print Logo')->first();
        $this->existing_app_logo = LogoSetting::where('name', 'App Logo')->first();
        if (isset($this->existing_print_logo)) {
            $this->saved_print_logo = Storage::url($this->existing_print_logo->image_url);
        }
        if (isset($this->existing_app_logo)) {
            $this->saved_app_logo = Storage::url($this->existing_app_logo->image_url);
        }
    }

    public function render()
    {
        return view('livewire.debit-notes.view-debit-note');
    }

    public function printDebitNote($id)
    {
        $invoice = Invoice::where('id', $this->debitNote->invoice_id)->first();
        $pdfContent = Pdf::loadView('livewire.printables.debit_note', [
            'debitNote' => $this->debitNote,
            'invoice' => $invoice,
            'saved_print_logo' => $this->saved_print_logo,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'DebitNote'.$this->debitNote->id.'.pdf'
        );
    }

    public function sendDebitNote()
    {
        dd('Sending debit note in the background..');
    }
}
