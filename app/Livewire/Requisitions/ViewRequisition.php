<?php

namespace App\Livewire\Requisitions;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Requisition;
use App\Models\Requisition\RequisitionMedia;
use App\Models\RequisitionApproval;
use App\Models\RequisitionItem;
use App\Models\User;
use App\Notifications\RequisitionApprovedByProcurement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Livewire\Component;
use Storage;

class ViewRequisition extends Component
{
    public ?Requisition $requisition;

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

    public ?array $media;

    public function mount(?int $id = null)
    {
        $this->requisition = Requisition::query()->with('currentMedia', 'supplier', 'media')->findOrFail($id);
        $this->requisitionId = $this->requisition->id;

        $this->media = $this->requisition->media->map(fn (RequisitionMedia $media) => (object) [
            'id' => $media->id,
            'name' => $media->name,
            'path' => Storage::url($media->path),
        ])->toArray();

        $this->media_path = $this->requisition->currentMedia?->path ?? '';

        $this->department = auth()->user()->employee;
    }

    public function render()
    {
        return view('livewire.requisitions.view-requisition');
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
                ->route('requisition.view', $this->requisition->id)
                ->with('message.danger', 'You have already  approved this requisition.');
        }

        try {
            DB::beginTransaction();
            $employee = auth()->user()->employee;
            RequisitionApproval::create([
                'requisition_id' => $this->requisition->id,
                'user_id' => auth()->user()->id,
                'department' => $employee?->department,
                'status' => $this->status,
                'notes' => $this->status_notes,
            ]);

            if ($this->status == 'approved') {
                Requisition::where('id', $this->requisition->id)->update(['approved_by_procurement' => true]);
            } else {
                Requisition::where('id', $this->requisition->id)->update(['approved_by_procurement' => false]);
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

        $lpo = PurchaseOrder::query()->firstOrCreate([
            'referenceable_id' => $this->requisition->id,
            'referenceable_type' => Requisition::class,
        ], [
            'reference_no' => $reference_no,
            'order_date' => $this->requisition->date,
            'due_date' => $this->requisition->expected_delivery_date,
            'notes' => $this->requisition->notes,
            'supplier_id' => $this->requisition->supplier_id,
            'tax' => null,
            'tax_type' => null,
            'subtotal' => $this->requisition->total,
            'tax_amount' => 0,
            'total_amount' => $this->requisition->total,
            'user_id' => auth()->user()->id,
        ]);

        $this->requisition->items->each(function (RequisitionItem $item) use ($lpo) {
            PurchaseOrderItem::query()->firstOrCreate([
                'purchase_order_id' => $lpo->id,
                'item' => $item->item,
                'quantity' => $item->quantity,
                'rate' => $item->market_rate,
                'amount' => $item->amount,
            ]);
        });

        return redirect()
            ->route('purchase-order.edit', $lpo->id)
            ->with('message.success', 'RFQ converted to LPO successfully.');
    }
}
