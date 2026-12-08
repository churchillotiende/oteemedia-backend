<?php

namespace App\Livewire\Payments;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CreatePayment extends Component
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

    // public function rules(): array
    // {
    //     return [
    //         // 'requested_by' => 'required|string',
    //         'date' => 'required|date',
    //         'priority' => 'nullable|string',
    //         'expected_delivery_date' => 'nullable|date',
    //         'notes' => 'nullable|string',
    //         'fields' => 'required|array',
    //         'fields.*.item' => 'required|string',
    //         'fields.*.quantity' => 'required|integer',
    //     ];
    // }

    // public function messages(): array
    // {
    //     return [
    //         // 'requested_by' => 'This field is required',
    //         'date' => 'This field is required',
    //         'priority' => 'This field is required',
    //         'fields.*.item.required' => 'The field item is required',
    //         'fields.*.quantity.required' => 'The field quantity is required',
    //     ];
    // }

    public function mount()
    {
        $this->invoices = Invoice::all();
    }

    public function submit()
    {
        // $this->validate();
        try {
            DB::beginTransaction();
            $count = Payment::withTrashed()->count();
            $rno = $count + 1;
            $this->reference_number = 'PN'.$rno;
            $payment = Payment::create([
                'reference_number' => $this->reference_number,
                'payment_date' => $this->payment_date,
                'payment_method' => $this->payment_method,
                'amount' => $this->amount,
                'receipt_no' => $this->receipt_no,
                'payable_type' => Payment::INVOICE,
                'payable_id' => $this->payable_id,
                'notes' => $this->notes,
                'user_id' => auth()->user()->id,
            ]);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
        }

        return redirect()->route('payments.index')->with('message.success', 'Payment received successfully!');
    }

    public function updated()
    {
        if ($this->payable_type == 'invoices') {
            // $this->invoices = Invoice::where('client_id', $this->client_id)->get();
            $this->invoices = Invoice::all();
        }
    }

    public function render()
    {
        return view('livewire.payments.create-payment');
    }
}
