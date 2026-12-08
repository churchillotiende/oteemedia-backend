<?php

namespace App\Livewire\DebitNotes;

use App\Models\Client;
use App\Models\DebitNote;
use App\Models\Invoice;
use App\Models\Tax;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CreateDebitNote extends Component
{
    public $clients = [];

    public $taxes = [];

    public $client_id;

    public $date;

    public $tax_type;

    public $invoice_id;

    public $tax;

    public $tax_value;

    public $amount;

    public $notes;

    public $invoices;

    public $reference_number;

    public $user_id;

    public $sub_total;

    public $total_tax;

    public $total = 0;

    public function mount()
    {
        $this->clients = Client::all();
        $this->taxes = Tax::all();
        $this->invoices = Invoice::all();
    }

    public function submit()
    {
        // $this->validate();

        $this->tax_value = 1 + ($this->tax / 100);

        $count = DebitNote::withTrashed()->count();
        $rn = $count + 1;
        $this->reference_number = 'DNO-'.$rn;
        $this->user_id = auth()->user()->id;

        if ($this->tax_type == 'inclusive') {
            $this->sub_total = $this->amount / $this->tax_value;
            $this->total_tax = $this->amount - $this->sub_total;
            $this->total = $this->amount;
        } else {
            $this->sub_total = $this->amount;
            $this->total_tax = $this->amount * ($this->tax / 100);
            $this->total = $this->sub_total + $this->total_tax;
        }

        try {
            DB::beginTransaction();
            $debitNote = DebitNote::create([
                'reference_number' => $this->reference_number,
                'client_id' => $this->client_id,
                'date' => $this->date,
                'tax_type' => $this->tax_type,
                'invoice_id' => $this->invoice_id,
                'tax' => $this->tax,
                'amount' => $this->amount,
                'notes' => $this->notes,
                'user_id' => $this->user_id,
                'sub_total' => $this->sub_total,
                'total_tax' => $this->total_tax,
                'total' => $this->total,
            ]);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }

        return redirect()->route('debit-notes.index')->with('message.success', 'Debit Note created successfully!');
    }

    public function updated($index)
    {
        $this->invoices = Invoice::where('client_id', $this->client_id)->get();
    }

    public function render()
    {
        return view('livewire.debit-notes.create-debit-note');
    }
}
