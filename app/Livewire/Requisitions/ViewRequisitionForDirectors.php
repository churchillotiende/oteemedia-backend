<?php

namespace App\Livewire\Requisitions;

use App\Models\Requisition;
use App\Models\RequisitionApproval;
use App\Models\User;
use App\Notifications\RequisitionApprovedByDirectors;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Livewire\Component;

class ViewRequisitionForDirectors extends Component
{
    public ?Requisition $requisition;

    public ?RequisitionApproval $requisitionApproval;

    public $requisitionId;

    public $status;

    public $status_notes;

    public $approval_status;

    public $exists;

    public $isPreviousStageApproved;

    public $hIA;

    public $iPSA;

    public $iTMS;

    public $iTSA;

    public function mount(?int $id = null)
    {
        $this->requisition = Requisition::findOrFail($id);
        $this->requisitionId = $this->requisition->id;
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

    public function render()
    {
        return view('livewire.requisitions.view-requisition-for-directors');
    }

    public function changeRequisitionStatus()
    {
        $this->validate();

        $this->validate();
        $exists = RequisitionApproval::where([
            'requisition_id' => $this->requisition->id,
            'user_id' => auth()->user()->id,
        ])->first();

        if ($exists) {
            return redirect()->route('requisition.view', $this->requisition->id)->with('message.danger', 'You have already  approved this requisition.');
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

            // TODO::Use if to show if the requisition was approved or rejected
            Requisition::where('id', $this->requisition->id)->update(['approved_by_directors' => true]);

            $allowedUsers = User::permission(['requisitions.update', 'requisitions.view', 'requisitions.approve'])->get();
            Notification::send($allowedUsers, new RequisitionApprovedByDirectors($this->requisition, $this->status));

            DB::commit();

            return redirect()->route('requisition.view', $this->requisition->id)->with('message.success', 'You have approved this requisition.');
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }
}
