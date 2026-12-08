<?php

namespace App\Livewire\Payments;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditPayment extends Component
{
    public $reference_number;

    public $payment_date;

    public $payment_method;

    public $amount;

    public $receipt_no;

    public $payable_type;

    public $payable_id;

    public $notes;

    public $invoices = [];

    public ?Payment $payment;

    public function rules(): array
    {
        return [
            'payable_type' => 'required|string',
            'payable_id' => 'required|integer',
            'payment_date' => 'required|date',
            'amount' => 'required|numeric',
            'receipt_no' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            // 'requested_by' => 'This field is required',
            'payable_type.required' => 'This field is required',
            'payable_id.required' => 'This field is required',
            'payment_date.required' => 'The field item is required',
            'amount.required' => 'The field quantity is required',
            'receipt_no.required' => 'The field quantity is required',
            'notes.required' => 'The field quantity is required',
        ];
    }

    public function mount(?int $id = null): void
    {
        $this->payment = $id ? Payment::findOrFail($id) : new Payment;
        $this->invoices = Invoice::all();
        $this->reference_number = $this->payment->reference_number;
        $this->payment_date = $this->payment->payment_date;
        $this->payment_method = $this->payment->payment_method;
        $this->amount = $this->payment->amount;
        $this->receipt_no = $this->payment->receipt_no;
        $this->payable_type = $this->payment->payable_type;
        $this->payable_id = $this->payment->payable_id;
        $this->notes = $this->payment->notes;
    }

    public function submit()
    {
        $this->validate();
        try {
            DB::beginTransaction();
            $count = Payment::withTrashed()->count();
            $rno = $count + 1;
            $this->reference_number = 'PN'.$rno;

            $this->payment->reference_number ??= $this->reference_number;
            $this->payment->payment_date = $this->payment_date;
            $this->payment->payment_method = $this->payment_method;
            $this->payment->amount = $this->amount;
            $this->payment->receipt_no = $this->receipt_no;
            $this->payment->payable_type = Payment::INVOICE;
            $this->payment->payable_id = $this->payable_id;
            $this->payment->notes = $this->notes;
            $this->payment->user_id = auth()->user()->id;
            $this->payment->save();

            $invoice = Invoice::findOrFail($this->payment->payable_id);
            if ($invoice->paid() >= $invoice->total) {
                Invoice::where('id', $invoice->id)->update([
                    'status' => 'PAID',
                ]);
            }

            if ($invoice->paid() < $invoice->total) {
                Invoice::where('id', $invoice->id)->update([
                    'status' => 'PARTIALY-PAID',
                ]);
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
        }

        return redirect()->route('invoice.view', $this->payment->payable_id)->with('message.success', 'Payment updated successfully!');
    }

    public function render()
    {
        return view('livewire.payments.edit-payment');
    }
}
