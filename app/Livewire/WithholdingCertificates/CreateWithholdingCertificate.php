<?php

namespace App\Livewire\WithholdingCertificates;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\WithholdingCertificate;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CreateWithholdingCertificate extends Component
{
    public $clients = [];

    public $invoices = [];

    public $client_id;

    public $invoice_id;

    public $certificate_date;

    public $amount_withheld;

    public $certificate_serial_no;

    public $payment_date;

    public $withholding_certificate;

    public $notes;

    public $reference_number;

    public function submit()
    {
        // $this->validate();

        try {
            DB::beginTransaction();
            $count = WithholdingCertificate::withTrashed()->count();
            $rno = $count + 1;
            $this->reference_number = 'WTH'.$rno;
            $withholdingCertificate = WithholdingCertificate::create([
                'reference_number' => $this->reference_number,
                'client_id' => $this->client_id,
                'invoice_id' => $this->invoice_id,
                'certificate_date' => $this->certificate_date,
                'amount_withheld' => $this->amount_withheld,
                'certificate_serial_no' => $this->certificate_serial_no,
                'payment_date' => $this->payment_date,
                'withholding_certificate' => $this->withholding_certificate,
                'notes' => $this->notes,
                'user_id' => auth()->user()->id,
            ]);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }

        return redirect()->route('withholding-certificates.index')->with('message.success', 'Withholding Certificate created successfully!');
    }

    public function mount()
    {
        $this->clients = Client::all();
        $this->invoices = Invoice::all();
    }

    public function render()
    {
        return view('livewire.withholding-certificates.create-withholding-certificate');
    }

    public function updated($index)
    {
        $this->invoices = Invoice::where('client_id', $this->client_id)->get();
    }
}
