<?php

namespace App\Livewire\PurchaseOrders;

use App\Enum\ExpenseReferenceType;
use App\Models\Expense;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderApproval;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class ViewPurchaseOrder extends Component
{
    public ?PurchaseOrder $purchaseOrder;

    public $purchaseOrderId;

    public $status;

    public $status_notes;

    public $approval_status;

    public $department;

    public $saved_print_logo;

    public $saved_app_logo;

    public function mount($id)
    {
        $this->purchaseOrder = PurchaseOrder::findOrFail($id);

        $this->purchaseOrderId = $this->purchaseOrder->id;

        $this->department = auth()->user()->employee;

        if (isset($this->existing_print_logo)) {
            $this->saved_print_logo = Storage::url($this->existing_print_logo->image_url);
        }
        if (isset($this->existing_app_logo)) {
            $this->saved_app_logo = Storage::url($this->existing_app_logo->image_url);
        }
    }

    public function render()
    {
        return view('livewire.purchase-orders.view-purchase-order');
    }

    public function rules(): array
    {

        return [
            'status' => 'required|string',
            // 'status_notes' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'This field is required',
            // 'status_notes.required' => 'This field is required',
        ];
    }

    public function printPurchaseOrder($id)
    {
        $pdfContent = Pdf::loadView('livewire.printables.purchase_order', [
            'purchaseOrder' => $this->purchaseOrder,
            'saved_print_logo' => $this->saved_print_logo,
            'saved_app_logo' => $this->saved_app_logo,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'purchaseOrder'.$this->purchaseOrder->id.'.pdf'
        );
    }

    public function approvePurchaseOrder($id)
    {
        $exists = PurchaseOrderApproval::where([
            'purchase_order_id' => $id,
            'approved_by' => auth()->user()->id,
        ])->first();

        if ($exists) {
            return redirect()->route('purchase-order.view', $this->purchaseOrder->id)->with('message.danger', 'You have already approved this purchase order.');
        }

        PurchaseOrderApproval::create([
            'purchase_order_id' => $id,
            'approved_by' => auth()->user()->id,
        ]);

        return redirect()->route('purchase-order.view', $this->purchaseOrder->id)->with('message.success', 'Purchase Order has been approved  successfully!');
    }

    public function changePurchaseOrderStatus()
    {
        $this->validate();
        $exists = PurchaseOrderApproval::where([
            'purchase_order_id' => $this->purchaseOrder->id,
            'user_id' => auth()->user()->id,
        ])->first();

        if ($exists) {
            return redirect()->route('purchase-order.view', $this->purchaseOrder->id)->with('message.danger', 'You have already  approved this purchase order.');
        }

        \DB::transaction(function () {
            $employee = auth()->user()->employee;
            // TODO::Fetch employee department
            PurchaseOrderApproval::create([
                'purchase_order_id' => $this->purchaseOrder->id,
                'user_id' => auth()->user()->id,
                'department' => $employee?->department,
                'status' => $this->status,
                'notes' => $this->status_notes,
            ]);

            PurchaseOrder::where('id', $this->purchaseOrder->id)->update(['approved_by_accounts' => true]);
        });

        return redirect()
            ->route('purchase-order.view', $this->purchaseOrder->id)
            ->with('message.success', 'You have approved this purchase order.');
    }

    public function convertToExpense()
    {
        $count = Expense::withTrashed()->count();
        $rno = $count + 1;
        $reference_number = 'EXP'.$rno;

        $expense = Expense::query()->firstOrCreate([
            'referenceable_id' => $this->purchaseOrder->id,
            'referenceable_type' => PurchaseOrder::class,
        ], [
            'reference_number' => $reference_number,
            'document_reference_number' => $this->purchaseOrder->reference_no,
            'reference_type' => ExpenseReferenceType::PURCHASE_ORDER->value,
            'date' => $this->purchaseOrder->order_date,
            'supplier_id' => $this->purchaseOrder->supplier_id,
            'project_id' => null,
            'proposal_id' => null,
            'amount' => $this->purchaseOrder->total_amount,
            'due_date' => $this->purchaseOrder->due_date,
            'notes' => $this->purchaseOrder->notes,
            'document_id' => $this->purchaseOrder->id,
            'user_id' => $this->purchaseOrder->user_id,
        ]);

        return redirect()
            ->route('expense.view', $expense->id)
            ->with('message.success', 'LPO converted to Expense successfully.');
    }
}
