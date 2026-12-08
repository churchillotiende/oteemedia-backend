<?php

namespace App\Livewire\Client;

use App\Models\Client;
use App\Models\Invoice;
use Livewire\Component;

class ViewClient extends Component
{
    public $client;

    public $invoices = [];

    public $statementOnAccount;

    public function mount($id)
    {
        $this->client = Client::findOrFail($id);
        $this->invoices = Invoice::where('client_id', $this->client->id)->get();
        $this->statementOnAccount = $this->getStatementOnAccount();
    }

    public function render()
    {
        return view('livewire.client.view-client');
    }

    public function getStatementOnAccount()
    {
        $invoices = Invoice::where('client_id', $this->client->id)
            ->with('payment')
            ->with('withholding')
            ->with('debitNote')
            ->with('creditNote')
            ->get();

        $i = 0;
        $statement = collect();
        foreach ($invoices as $invoice) {
            $i++;
            $invoice_id = $invoice->id;
            // $tid = gen4tid('Inv-', $invoice->tid);
            // $note = $invoice->notes;
            $inv_record = (object) [
                'id' => $i,
                'date' => $invoice->invoice_date,
                'type' => 'invoice',
                'note' => $invoice->title,
                'debit' => $invoice->total,
                'credit' => 0,
                'invoice_id' => $invoice_id,
            ];

            $payments = collect();
            foreach ($invoice->payment as $pmt) {
                $thisInvoice = Invoice::where('id', $pmt->payable_id)->first();
                if (! $thisInvoice) {
                    continue;
                }
                $i++;
                $reference = $thisInvoice->reference_number;
                $mode = $pmt->payment_method;
                $account = $thisInvoice->account->name;
                $amount = $pmt->amount;
                $record = (object) [
                    'id' => $i,
                    'date' => $pmt->payment_date,
                    'type' => 'payment',
                    'note' => ' reference: '.$reference.' mode: '
                        .ucfirst($mode).', account: '.$account.', amount: '.number_format($amount, 2),
                    'debit' => 0,
                    'credit' => $pmt->amount,
                    'invoice_id' => $invoice_id,
                    'payment_item_id' => $pmt->id,
                ];
                $payments->add($record);
            }

            // TODO::Since only one of these is issued to an invoice, remove array
            $withholdings = collect();
            // foreach ($invoice->withholding as $pmt) {
            //     $i++;
            //     $reference = @$pmt->reference_number;
            //     $certificate = @$pmt->certificate_serial_no;
            //     $note =@$pmt->notes;
            //     $date = @$pmt->certificate_date;
            //     $record = (object) array(
            //         'id' => $i,
            //         'date' => $date,
            //         'type' => 'withholding',
            //         'note' => "{$reference} - {$certificate} - {$note}",
            //         'debit' => 0,
            //         'credit' => $pmt->amount_withheld,
            //         'invoice_id' => $invoice_id,
            //         'withholding_item_id' => $pmt->id
            //     );
            //     $withholdings->add($record);
            // }

            $creditnotes = collect();
            // foreach ($invoice->creditNote as $cnote) {
            //     $i++;
            //     $record = (object) array(
            //         'id' => $i,
            //         'date' => $cnote->date,
            //         'type' => 'credit-note',
            //         'note' => $cnote->note,
            //         'debit' => 0,
            //         'credit' => $cnote->total,
            //         'invoice_id' => $invoice_id,
            //         'creditnote_id' => $cnote->id
            //     );
            //     $creditnotes->add($record);
            // }

            $debitnotes = collect();
            // foreach ($invoice->debitNote as $dnote) {
            //     $i++;
            //     $record = (object) array(
            //         'id' => $i,
            //         'date' => $dnote->date,
            //         'type' => 'debit-note',
            //         'note' => $dnote->note,
            //         'dedit' => $dnote->total,
            //         'credit' => 0,
            //         'invoice_id' => $invoice_id,
            //         'debitnote_id' => $dnote->id
            //     );
            //     $debitnotes->add($record);
            // }

            $statement->add($inv_record);
            $statement = $statement->merge($payments);
            $statement = $statement->merge($creditnotes);
            $statement = $statement->merge($withholdings);
        }

        $invoices = collect();

        foreach ($statement as $row) {
            if ($row->type == 'invoice') {
                $invoices->add($row);
            } else {
                $last_invoice = $invoices->last();
                if ($last_invoice->invoice_id == $row->invoice_id) {
                    $last_invoice->credit += $row->credit;
                }
            }
        }

        // dd($invoices);

        return $invoices;
    }

    public function printClientStatementOnAccount($id)
    {
        dd('printing ');
    }
}
