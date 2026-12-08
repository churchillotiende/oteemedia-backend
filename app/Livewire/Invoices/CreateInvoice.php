<?php

namespace App\Livewire\Invoices;

use App\Models\BankAccount;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Tax;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CreateInvoice extends Component
{
    public $clients = [];

    public $fields = [];

    public $taxes = [];

    public $bankAccounts = [];

    public $client_id;

    public $reference_number;

    public $invoice_date;

    public $due_date;

    public $tax;

    public $tax_type;

    public $currency;

    public $exchange_rate = 1;

    public $title;

    public $subtotal = 0;

    public $tax_amount = 0;

    public $total = 0;

    public $bank_account_id;

    public $credit_period;

    public $terms;

    public $generated_by;

    public $status = 'pending';

    public $index;

    public $tax_value;

    public function mount()
    {
        $this->bankAccounts = BankAccount::all();
        $this->clients = Client::all();
        $this->taxes = Tax::all();

        $this->fields = [
            ['id' => null, 'item' => '', 'quantity' => '', 'rate' => '', 'amount' => '', 'uuid' => strval(\Str::uuid())],
        ];
    }

    public function rules(): array
    {
        return [
            'client_id' => 'required|numeric',
            'invoice_date' => 'required|date',
            'due_date' => 'required|date',
            'tax' => 'nullable|string',
            'currency' => 'required|string',
            // 'exchange_rate' => 'required|numeric',
            'title' => 'required|string',
            'bank_account_id' => 'required|numeric',
            // 'generated_by' => 'required|numeric',
            'fields' => 'required|array',
            'fields.*.item' => 'required|string',
            'fields.*.quantity' => 'required|numeric',
            'fields.*.rate' => 'required|numeric',
            'fields.*.amount' => 'required|numeric',
        ];
    }

    public function messages(): array
    {
        return [

            'client_id' => 'This field is required',
            'invoice_date' => 'This field is required',
            'due_date' => 'This field is required',
            'tax' => 'This field is required',
            'currency' => 'This field is required',
            // 'exchange_rate' => 'This field is required',
            'title' => 'This field is required',
            'bank_account_id' => 'This field is required',
            // 'generated_by' => 'This field is required',
            'fields.*.item.required' => 'The field item is required',
            'fields.*.quantity.required' => 'The field quantity is required',
            'fields.*.rate.required' => 'The field rate is required',
            'fields.*.amount.required' => 'The field amount is required',
        ];
    }

    public function submit()
    {
        try {
            DB::beginTransaction();
            $count = Invoice::withTrashed()->count();
            $rno = $count + 1;
            $this->reference_number = 'INV0'.$rno;
            // $this->subtotal = array_sum($amounts);
            // $this->tax_amount = ($this->tax * $this->subtotal) / 100;
            // $this->total = $this->tax_amount + $this->subtotal;
            $this->generated_by = auth()->user()->id;
            $invoice = Invoice::create([
                'client_id' => $this->client_id,
                'reference_number' => $this->reference_number,
                'invoice_date' => $this->invoice_date,
                'due_date' => $this->due_date,
                'tax' => $this->tax,
                'tax_type' => $this->tax_type,
                'currency' => $this->currency,
                'exchange_rate' => 1,
                'title' => $this->title,
                'subtotal' => $this->subtotal,
                'tax_amount' => $this->tax_amount,
                'total' => $this->total,
                'bank_account_id' => $this->bank_account_id,
                'credit_period' => $this->credit_period,
                'terms' => $this->terms,
                'generated_by' => $this->generated_by,
                'status' => $this->status,
            ]);

            $invoice->items()->createMany($this->fields ?? null);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            //throw $th;
        }

        return redirect()->route('invoices.index')->with('message.success', 'Invoice created successfully!');
    }

    public function render()
    {
        return view('livewire.invoices.create-invoice');
    }

    public function addField(): void
    {
        $this->fields[] = ['id' => null, 'item' => '', 'quantity' => '', 'rate' => '', 'amount' => '', 'uuid' => strval(\Str::uuid())];
    }

    public function removeField(int $id): void
    {
        array_splice($this->fields, $id, 1);
    }

    public function updated($index)
    {
        if (preg_match('/\.(\d+)\./', $index, $matches)) {
            $number = $matches[1];
            $index = $number;
        }

        if ($index == 'tax') {
            $this->tax = $this->tax;
        }

        $this->fields[$index]['quantity'] = empty($this->fields[$index]['quantity'])
            ? 0
            : intval($this->fields[$index]['quantity']);
        $this->fields[$index]['rate'] = empty($this->fields[$index]['rate'])
            ? 0
            : intval($this->fields[$index]['rate']);

        $this->fields[$index]['amount'] = $this->fields[$index]['quantity'] * $this->fields[$index]['rate'];

        $this->tax_value = 1 + ($this->tax / 100);

        if ($this->tax_type == 'EXCLUSIVE') {
            $amounts = [];
            foreach ($this->fields as $field) {
                array_push($amounts, $field['amount'] ?? 0);
            }

            $this->subtotal = array_sum($amounts);
            $this->tax_amount = ($this->tax * $this->subtotal) / 100;
            $this->total = $this->tax_amount + $this->subtotal;
        } elseif ($this->tax_type == 'INCLUSIVE') {
            $amounts = [];
            foreach ($this->fields as $field) {
                array_push($amounts, $field['amount'] ?? 0);
            }

            $this->subtotal = round(array_sum($amounts) / $this->tax_value, 2);

            $this->tax_amount = round(array_sum($amounts) - $this->subtotal, 2);
            $this->total = $this->tax_amount + $this->subtotal;
        } else {
            $amounts = [];
            foreach ($this->fields as $field) {
                array_push($amounts, $field['amount'] ?? 0);
            }

            $this->subtotal = array_sum($amounts);

            $this->tax_amount = ($this->tax * $this->subtotal) / 100;
            $this->total = $this->tax_amount + $this->subtotal;
        }
    }
}
