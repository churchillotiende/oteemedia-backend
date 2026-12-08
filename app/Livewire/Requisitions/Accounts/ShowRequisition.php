<?php

namespace App\Livewire\Requisitions\Accounts;

use App\Models\Requisition;
use App\Models\Requisitions\TravelRequisition;
use App\Services\Requisitions\RequisitionService;
use Livewire\Component;

class ShowRequisition extends Component
{
    public $requisition;

    public ?string $statusNotes;

    public ?string $status;

    public $media_path;

    public ?int $requisitionId;

    protected $rules = [
        'status' => 'required|string|in:approved,rejected,pending',
        'statusNotes' => 'nullable|string|max:500',
    ];

    public function mount(int $id)
    {
        $this->requisition = Requisition::query()->find($id) ?? TravelRequisition::query()->find($id);

        $this->requisitionId = $this->requisition->id;

        if (! $this->requisition) {
            return redirect(route('accounts-travel-requisitions.index'))->with('message.danger', 'Requisition not found');
        }

        $this->media_path = $this->requisition->currentMedia?->path ?? '';
    }

    public function changeRequisitionStatus(RequisitionService $service)
    {
        $this->validate();

        try {
            $user = auth()->user();
            $service->changeRequisitionStatus($this->requisition, [
                'status' => $this->status,
                'status_notes' => $this->statusNotes,
            ], $user);

            session()->flash('success', "Travel Requisition Status changed to.'{$this->status}'");
        } catch (\Throwable $e) {
            session()->flash('error', 'Failed to update status'.$e->getMessage());

        }
    }

    public function convertToPurchaseOrder(RequisitionService $service)
    {
        try {
            $purchaseOrder = $service->convertToPurchaseOrder($this->requisition);
            session()->flash('success', 'Requisition converted to purchase order'.$purchaseOrder->reference_no);
        } catch (\Throwable $e) {
            session()->flash('error', 'Failed to convert to purchase order'.$e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.requisitions.accounts.show-requisition', ['requisition' => $this->requisition]);
    }
}
