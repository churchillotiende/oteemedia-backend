<?php

namespace App\Livewire\Requisitions\Director;

use App\Models\Requisitions\TravelRequisition;
use App\Services\Requisitions\RequisitionService;
use Livewire\Component;

class ShowRequisition extends Component
{
    public $requisition;

    public $statusNotes;

    public $status;

    public $media_path;

    public ?int $requisitionId;

    public ?string $department;

    protected $rules = [
        'status' => 'required|string|in:approved,rejected,pending',
        'statusNotes' => 'nullable|string|max:500',
    ];

    public function mount(int $id)
    {
        $this->requisition = TravelRequisition::find($id)
                            ?? TravelRequisition::find($id);

        $this->requisitionId = $this->requisition->id;

        $this->department = auth()->user()?->employee;

        if (! $this->requisition) {
            session()->flash('error', 'Requisition not found.');

            return redirect()->route('director-travel-requisitions.index');
        }

        $this->media_path = $this->requisition->currentMedia?->path ?? '';
    }

    public function approveRequisition(RequisitionService $service)
    {
        $userId = auth()->id();

        if ($service->approveRequisition($this->requisition, $userId)) {
            session()->flash('success', 'Requisition approved successfully.');
        } else {
            session()->flash('error', 'Requisition already approved by this user.');
        }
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

            session()->flash('success', "Requisition status updated to '{$this->status}'.");
        } catch (\Throwable $e) {
            session()->flash('error', 'Failed to update status: '.$e->getMessage());
        }
    }

    public function convertToPurchaseOrder(RequisitionService $service)
    {
        try {
            $purchaseOrder = $service->convertToPurchaseOrder($this->requisition);

            session()->flash('success', 'Requisition converted to Purchase Order: '.$purchaseOrder->reference_no);
        } catch (\Throwable $e) {
            session()->flash('error', 'Failed to convert to Purchase Order: '.$e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.requisitions.director.show-requisition', [
            'requisition' => $this->requisition,
        ]);
    }
}
