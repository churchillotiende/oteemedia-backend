<?php

namespace App\Livewire\PurchaseOrders;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderApproval;
use App\Models\User;
use App\Notifications\PurchaseOrderApprovedByDirector;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Livewire\Component;

class ViewPurchaseOrderForDirectors extends Component
{
    public ?PurchaseOrder $purchaseOrder;

    public $purchaseOrderId;

    public $status;

    public $status_notes;

    public $approval_status;

    public $exists;

    public function mount(?int $id = null)
    {

        $this->purchaseOrder = PurchaseOrder::findOrFail($id);
        $this->purchaseOrderId = $this->purchaseOrder->id;
    }

    public function rules(): array
    {

        return [
            'status' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'This field is required',
        ];
    }

    public function render()
    {
        return view('livewire.purchase-orders.view-purchase-order-for-directors');
    }

    public function changePurchaseOrderStatus()
    {
        $this->validate();
        $exists = PurchaseOrderApproval::where([
            'purchase_order_id' => $this->purchaseOrder->id,
            'user_id' => auth()->user()->id,
        ])->first();

        if ($exists) {
            return redirect()->route('director-purchase-orders.view', $this->purchaseOrder->id)->with('message.danger', 'You have already  approved this purchase order.');
        }

        try {
            DB::beginTransaction();
            $employee = auth()->user()->employee;
            PurchaseOrderApproval::create([
                'purchase_order_id' => $this->purchaseOrder->id,
                'user_id' => auth()->user()->id,
                'department' => $employee?->department,
                'status' => $this->status,
                'notes' => $this->status_notes,
            ]);

            PurchaseOrder::where('id', $this->purchaseOrder->id)->update(['approved_by_directors' => true]);

            $allowedUsers = User::permission(['purchase_orders.update', 'purchase_orders.view', 'purchase_orders.approve'])->get();
            Notification::send($allowedUsers, new PurchaseOrderApprovedByDirector($this->purchaseOrder, $this->status));

            DB::commit();

            return redirect()->route('director-purchase-orders.view', $this->purchaseOrder->id)->with('message.success', 'You have approved this purchase order.');
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }
}
