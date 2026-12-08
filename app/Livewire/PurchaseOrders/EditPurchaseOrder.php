<?php

namespace App\Livewire\PurchaseOrders;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use App\Models\Tax;
use App\Models\User;
use App\Notifications\PurchaseOrderCreated;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Livewire\Component;

class EditPurchaseOrder extends Component
{
    public $fields = [];

    public $suppliers = [];

    public $taxes = [];

    public $order_date;

    public $due_date;

    public $notes;

    public $reference_no;

    public $supplier_id;

    public $tax;

    public $tax_type;

    public $subtotal;

    public $tax_amount;

    public $total_amount;

    public $tax_active;

    public $tax_value;

    public ?PurchaseOrder $purchaseOrder;

    public function rules(): array
    {
        return [
            'supplier_id' => 'required|numeric',
            'order_date' => 'required|date',
            'due_date' => 'required|date',
            // 'tax' => 'required',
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
            'supplier_id' => 'This field is required',
            'order_date' => 'This field is required',
            'due_date' => 'This field is required',
            // 'tax' => 'This field is required',
            'fields.*.item.required' => 'The field item is required',
            'fields.*.quantity.required' => 'The field quantity is required',
            'fields.*.rate.required' => 'The field rate is required',
            'fields.*.amount.required' => 'The field amount is required',
        ];
    }

    public function mount(?int $id = null): void
    {
        $this->suppliers = Supplier::all();
        $this->taxes = Tax::all();

        $this->purchaseOrder = $id ? PurchaseOrder::findOrFail($id) : new PurchaseOrder;
        $this->order_date = $this->purchaseOrder->order_date;
        $this->due_date = $this->purchaseOrder->due_date;
        $this->notes = $this->purchaseOrder->notes;
        $this->reference_no = $this->purchaseOrder->reference_no;
        $this->supplier_id = $this->purchaseOrder->supplier_id;
        $this->tax = $this->purchaseOrder->tax;
        $this->tax_type = $this->purchaseOrder->tax_type;
        $this->subtotal = $this->purchaseOrder->subtotal;
        $this->tax_amount = $this->purchaseOrder->tax_amount;
        $this->total_amount = $this->purchaseOrder->total_amount;
        $this->tax_active = true;

        $new_field = [
            ['id' => null, 'item' => '', 'quantity' => '', 'rate' => '', 'amount' => '', 'uuid' => strval(\Str::uuid())],
        ];

        $this->fields = count($this->purchaseOrder->items) > 0
            ? $this->purchaseOrder->items->map(fn (PurchaseOrderItem $item) => [
                'id' => $item->id,
                'item' => $item->item,
                'quantity' => $item->quantity,
                'rate' => $item->rate,
                'amount' => $item->amount,
                'uuid' => strval(\Str::uuid()),
            ])->toArray() : $new_field;
    }

    public function submit()
    {
        $this->validate();
        $amounts = [];
        foreach ($this->fields as $field) {
            array_push($amounts, $field['amount'] ?? 0);
        }
        try {
            DB::beginTransaction();
            $count = PurchaseOrder::withTrashed()->count();
            $rno = $count + 1;
            $this->reference_no = 'POD0'.$rno;

            $this->purchaseOrder->reference_no ??= $this->reference_no;
            $this->purchaseOrder->order_date = $this->order_date;
            $this->purchaseOrder->due_date = $this->due_date;
            $this->purchaseOrder->notes = $this->notes;
            $this->purchaseOrder->reference_no = $this->reference_no;
            $this->purchaseOrder->supplier_id = $this->supplier_id;
            $this->purchaseOrder->tax = $this->tax;
            $this->purchaseOrder->tax_type = $this->tax_type;
            $this->purchaseOrder->subtotal = $this->subtotal;
            $this->purchaseOrder->tax_amount = $this->tax_amount;
            $this->purchaseOrder->total_amount = $this->total_amount;
            $this->purchaseOrder->user_id = auth()->user()->id;

            $this->purchaseOrder->save();
            $this->purchaseOrder->items()->delete();
            $this->purchaseOrder->items()->createMany($this->fields);

            $allowedUsers = User::permission(['purchase_orders.update', 'purchase_orders.view', 'purchase_orders.approve'])->get();
            Notification::send($allowedUsers, new PurchaseOrderCreated($this->purchaseOrder));

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            throw ($th);
        }

        return redirect()->route('purchase-orders.index')->with('message.success', 'Purchase Order updated successfully!');
    }

    public function render()
    {
        return view('livewire.purchase-orders.edit-purchase-order');
    }

    public function addField(): void
    {
        $this->fields[] = ['id' => null, 'item' => '', 'quantity' => '', 'rate' => '', 'amount' => '', 'uuid' => strval(\Str::uuid())];
    }

    public function removeField(int $id): void
    {
        array_splice($this->fields, $id, 1);
        $this->calculate_totals();
    }

    // public function supplierChanged($supplier)
    // {
    //     $supplier = Supplier::findOrFail($supplier);
    //     if ($supplier->is_tax_exempted) {
    //         $this->tax_active = false;
    //     }
    // }

    public function updated($property)
    {
        if (preg_match("/^fields\.(\d+)\.[a-zA-Z]+$/", $property, $matches)) {
            $index = $matches[1];
            $this->fields[$index]['quantity'] = empty($this->fields[$index]['quantity'])
                ? 0
                : intval($this->fields[$index]['quantity']);
            $this->fields[$index]['rate'] = empty($this->fields[$index]['rate'])
                ? 0
                : intval($this->fields[$index]['rate']);
            $this->fields[$index]['amount'] = $this->fields[$index]['quantity'] * $this->fields[$index]['rate'];
            $this->calculate_totals();
        }

        if ($property == 'supplier_id') {
            $supplier = Supplier::findOrFail($this->supplier_id);
            if ($supplier->is_tax_exempted) {
                $this->tax_active = false;
            } else {
                $this->tax_active = true;
            }
        }

        // if ($property == 'client_id') {
        //     $client = Client::findOrFail($this->client_id);
        //     if ($client->is_tax_exempted) {
        //         $this->tax_active = false;
        //     } else {
        //         $this->tax_active = true;
        //     }
        // }

        if ($property == 'tax') {
            $this->calculate_totals();
        }
        if ($property == 'tax_type') {
            $this->calculate_totals();
        }
    }

    public function calculate_totals()
    {
        $this->tax_value = 1 + ($this->tax / 100);

        if ($this->tax_type == 'EXCLUSIVE') {

            $sum = 0;
            foreach ($this->fields as $field) {
                $sum += intval($field['amount']);
            }
            $this->subtotal = $sum;

            $this->tax_amount = ($this->tax * $this->subtotal) / 100;
            $this->total_amount = $this->tax_amount + $this->subtotal;
        } elseif ($this->tax_type == 'INCLUSIVE') {

            $sum = 0;
            foreach ($this->fields as $field) {
                $sum += intval($field['amount']);
            }
            // $this->subtotal = $sum;
            // $amounts = [];
            // foreach ($this->fields as $field) {
            //     array_push($amounts, $field['amount'] ?? 0);
            // }

            $this->subtotal = round($sum / $this->tax_value, 2);
            $this->tax_amount = round($sum - $this->subtotal, 2);

            $this->total_amount = $this->tax_amount + $this->subtotal;
        } else {

            $sum = 0;
            foreach ($this->fields as $field) {
                $sum += intval($field['amount']);
            }

            // $amounts = [];
            // foreach ($this->fields as $field) {
            //     array_push($amounts, $field['amount'] ?? 0);
            // }

            $this->subtotal = $sum;

            $this->tax_amount = ($this->tax * $this->subtotal) / 100;
            $this->total_amount = $this->tax_amount + $this->subtotal;
        }
    }
}
