<?php

namespace App\Livewire\PurchaseOrders;

use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\Tax;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CreatePurchaseOrder extends Component
{
    public $suppliers = [];

    public $taxes = [];

    public $order_date;

    public $due_date;

    public $notes;

    public $reference_no;

    public $supplier_id;

    public $tax;

    public $subtotal;

    public $tax_amount;

    public $total_amount;

    public $fields = [];

    // public function rules(): array
    // {
    //     return [
    //         'supplier_id' => 'required|numeric',
    //         'order_date' => 'required|date',
    //         'due_date' => 'required|date',
    //         'tax' => 'required',
    //         'notes' => 'nullable|string',
    //         'fields' => 'required|array',
    //         'fields.*.item' => 'required|string',
    //         'fields.*.quantity' => 'required|numeric',
    //         'fields.*.rate' => 'required|numeric',
    //         'fields.*.amount' => 'required|numeric',
    //     ];
    // }

    // public function messages(): array
    // {
    //     return [
    //         'supplier_id' => 'This field is required',
    //         'order_date' => 'This field is required',
    //         'due_date' => 'This field is required',
    //         'tax' => 'This field is required',
    //         'fields.*.item.required' => 'The field item is required',
    //         'fields.*.quantity.required' => 'The field quantity is required',
    //         'fields.*.rate.required' => 'The field rate is required',
    //         'fields.*.amount.required' => 'The field amount is required',
    //     ];
    // }

    public function mount()
    {
        $this->suppliers = Supplier::all();
        $this->taxes = Tax::all();
        $this->fields = [
            ['id' => null, 'item' => '', 'quantity' => 0, 'rate' => 0, 'amount' => 0, 'uuid' => strval(\Str::uuid())],
        ];
    }

    public function submit()
    {
        $amounts = [];
        foreach ($this->fields as $field) {
            array_push($amounts, $field['amount'] ?? 0);
        }

        try {
            DB::beginTransaction();
            $count = PurchaseOrder::withTrashed()->count();
            $rno = $count + 1;
            $this->reference_no = 'POD0'.$rno;

            $this->subtotal = array_sum($amounts);

            $this->tax_amount = ($this->tax * $this->subtotal) / 100;
            $this->total_amount = $this->tax_amount + $this->subtotal;

            $purchaseOrder = PurchaseOrder::create([
                'supplier_id' => $this->supplier_id,
                'reference_no' => $this->reference_no,
                'order_date' => $this->order_date,
                'due_date' => $this->due_date,
                'notes' => $this->notes,
                'tax' => $this->tax,
                'user_id' => auth()->user()->id,
                'subtotal' => $this->subtotal,
                'tax_amount' => $this->tax_amount,
                'total_amount' => $this->total_amount,

            ]);

            $purchaseOrder->items()->createMany($this->fields);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
        }

        return redirect()->route('purchase-orders.index')->with('message.success', 'Purchase Order created successfully!');
    }

    public function render()
    {
        return view('livewire.purchase-orders.create-purchase-order');
    }

    public function addField(): void
    {
        $this->fields[] = ['id' => null, 'item' => '', 'quantity' => 0, 'rate' => 0, 'amount' => 0, 'uuid' => strval(\Str::uuid())];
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

        $amounts = [];
        foreach ($this->fields as $field) {
            array_push($amounts, $field['amount'] ?? 0);
        }

        $this->subtotal = array_sum($amounts);

        $this->tax_amount = ($this->tax * $this->subtotal) / 100;
        $this->total_amount = $this->tax_amount + $this->subtotal;
    }
}
