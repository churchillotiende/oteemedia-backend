<?php

namespace App\Livewire\Requisitions;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\RequisitionApproval;
use App\Models\Requisitions\TravelRequisition;
use App\Models\RequisitionTravelList;
use App\Models\User;
use App\Notifications\RequisitionApprovedByProcurement;
use DB;
use Livewire\Component;
use Notification;

class ViewTravelRequisition extends Component
{
    public ?TravelRequisition $requisition;

    public ?RequisitionApproval $requisitionApproval;

    public $requisitionId;

    public $status;

    public $status_notes;

    public $approval_status;

    public $exists;

    public $isPreviousStageApproved;

    public $iTSA;

    public $iPSA;

    public $iTMS;

    public $department;

    public $media_path;

    public function mount(?int $id = null)
    {
        $this->requisition = TravelRequisition::query()->findOrFail($id);
        $this->requisitionId = $this->requisition->id;

        $this->media_path = $this->requisition->currentMedia?->path ?? '';

        $this->department = auth()->user()->employee;
    }

    public function render()
    {
        return view('livewire.requisitions.view-travel-requisition');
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

    public function approveRequisition($id)
    {
        $exists = RequisitionApproval::where([
            'requisition_id' => $this->requisition->id,
            'status_by' => auth()->user()->id,
        ])->first();

        if ($exists) {
            return redirect()
                ->route('requisition.view', $this->requisition->id)
                ->with('message.danger', 'You have already  approved this requisition.');
        }

        RequisitionApproval::create([
            'requisition_id' => $this->requisition->id,
            'status_by' => auth()->user()->id,
            'stage' => 1,
            'status' => 'approved',
        ]);

        return redirect()
            ->route('requisition.view', $this->requisition->id)
            ->with('message.success', 'Requisition has been approved  successfully!');
    }

    public function changeRequisitionStatus()
    {
        $this->validate();
        $exists = RequisitionApproval::where([
            'requisition_id' => $this->requisition->id,
            'user_id' => auth()->user()->id,
        ])->first();

        if ($exists) {
            return redirect()
                ->route('travel-requisition.view', $this->requisition->id)
                ->with('message.danger', 'You have already  approved this requisition.');
        }

        try {
            DB::beginTransaction();
            $employee = auth()->user()?->employee;
            RequisitionApproval::create([
                'requisition_id' => $this->requisition->id,
                'user_id' => auth()->user()->id,
                'department' => $employee?->department,
                'status' => $this->status,
                'notes' => $this->status_notes,
            ]);

            if ($this->status == 'approved') {
                TravelRequisition::where('id', $this->requisition->id)->update(['approved_by_procurement' => true]);
            } else {
                TravelRequisition::where('id', $this->requisition->id)->update(['approved_by_procurement' => false]);
            }

            DB::commit();

            $allowedUsers = User::permission(['requisitions.update', 'requisitions.view', 'requisitions.approve'])->get();
            Notification::send($allowedUsers, new RequisitionApprovedByProcurement($this->requisition, $this->status));

            return redirect()
                ->route('requisition.view', $this->requisition->id)
                ->with('message.success', 'You have approved this requisition.');
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    public function convertToPurchaseOrder()
    {
        $count = PurchaseOrder::withTrashed()->count();
        $rno = $count + 1;
        $reference_no = 'POD0'.$rno;

        $lpo = PurchaseOrder::query()->firstOrCreate(
            [
                'referenceable_id' => $this->requisition->id,
                'referenceable_type' => Requisition::class,
            ],
            [
                'reference_no' => $reference_no,
                'order_date' => $this->requisition->departure_date,
                'due_date' => $this->requisition->return_date,
                'notes' => $this->requisition->note,
                'supplier_id' => $this->requisition->supplier_id,
                'tax' => null,
                'tax_type' => null,
                'subtotal' => $this->requisition->total,
                'tax_amount' => 0,
                'total_amount' => $this->requisition->total,
                'user_id' => auth()->user()->id,
            ],
        );

        $this->requisition->items->each(function (RequisitionTravelList $item) use ($lpo) {
            PurchaseOrderItem::query()->firstOrCreate([
                'purchase_order_id' => $lpo->id,
                'item' => $item->travel_item,
                'quantity' => $item->travel_quantity,
                'rate' => $item->cost,
                'amount' => $item->cost * $item->travel_quantity,
            ]);

            return redirect()
                ->route('purchase-order.edit', $lpo->id)
                ->with('message.success', 'RFQ converted to LPO successfully.');
        });
    }
}
