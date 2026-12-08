<?php

namespace App\Livewire\Refunds;

use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Refund;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditRefund extends Component
{
    public ?Refund $refund;

    public $invoices;

    public $clients;

    public $reference_number;

    public $date;

    public $invoice_id;

    public $amount;

    public $notes;

    public $user_id;

    public ?Collection $expenses;

    public ?string $source_id;

    public ?int $expense_id = null;

    public $amount_to_be_refunded;

    public $amount_after_refund;

    public function mount(?int $id = null): void
    {
        $this->refund = $id ? Refund::findOrFail($id) : new Refund;
        $this->expenses = Expense::query()->get();
        $this->invoices = Invoice::all();
        $this->reference_number = $this->refund->reference_number;
        $this->date = $this->refund->date;
        $this->invoice_id = $this->refund->invoice_id ?? null;
        $this->expense_id = $this->refund->expense_id ?? null;
        $this->amount = $this->refund->amount;
        $this->notes = $this->refund->notes;
        $this->user_id = $this->refund->user_id;
        $this->source_id = $this->refund->source_id ?? '';
        $this->amount_to_be_refunded = $this->refund->amount_to_be_refunded;
        $this->amount_after_refund = $this->refund->amount_after_refund;
    }

    public function rules(): array
    {
        return [
            'date' => 'required|date',
            'invoice_id' => 'required|integer',
            'amount' => [
                'required',
                'numeric',
                'min:1',
                // function ($attribute, $value, $fail) {
                //     $invoice = Invoice::findOrFail($this->invoice_id);
                //     $refund_amount = $invoice->paid() - $invoice->total;
                //     if ($value > $refund_amount) {
                //         $fail('The amount cannot be more than the excess paid on the invoice.');
                //     }
                // },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'date.required' => 'This field is required',
            'invoice_id.required' => 'This field is required',
            'amount.required' => 'This field is required',
            'amount.min' => 'Enter a value more than 1.',
        ];
    }

    public function submit()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            $count = Refund::withTrashed()->count();

            $rn = $count + 1;
            $this->reference_number = 'RFD-'.$rn;
            $this->user_id = auth()->user()->id;
            $this->refund->amount_to_be_refunded = $this->amount_to_be_refunded;
            $this->refund->reference_number ??= $this->reference_number;
            $this->refund->date = $this->date;
            $this->refund->invoice_id = $this->invoice_id ? $this->invoice_id : null;
            $this->refund->expense_id = $this->expense_id ? $this->expense_id : null;
            $this->refund->amount = $this->amount;
            $this->refund->amount_after_refund = (float) ($this->amount - $this->amount_to_be_refunded);
            $this->refund->notes = $this->notes;
            $this->refund->user_id = $this->user_id;
            $this->refund->source_id = $this->source_id;
            $this->refund->save();

            //TODO :Edit invoice status

            // $this->post_transaction($this->creditNote);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }

        return redirect()->route('refunds.index')->with('message.success', 'Refund saved successfully!');
    }

    public function render()
    {
        return view('livewire.refunds.edit-refund');
    }

    public function updated($property)
    {

        if ($property === 'invoice_id') {
            $invoice = Invoice::where('id', $this->invoice_id)->first();

            $invoice ? $this->amount = $invoice->total - $invoice->paid() - $invoice->refunded() : $this->amount = 0;
        }

        if ($property === 'expense_id') {
            $expense = Expense::where('id', $this->expense_id)->first();

            $expense ? $this->amount = $expense->amount - $expense->paid() : $this->amount = 0;

        }
        if ($property === 'source_id') {
            // Reset fields related to source change
            $this->amount = 0;
            $this->invoice_id = null;
            $this->expense_id = null;
        }
    }
}
