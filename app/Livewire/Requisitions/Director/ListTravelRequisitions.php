<?php

namespace App\Livewire\Requisitions\Director;

use App\Models\Requisitions\TravelRequisition;
use Auth;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class ListTravelRequisitions extends Component
{
    use WithPagination;

    public ?string $search;

    public $deleteId;

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $requisition = TravelRequisition::findOrFail($this->deleteId);
        $requisition->items()->delete();
        $requisition->delete();

        return redirect()->route('travel-requisitions.index')->with('message.success', 'Travel Requisition has beeen deleted successfully');
    }

    public function render()
    {
        $requisitions = TravelRequisition::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('reference_no', 'like', "%{$this->search}%")
            )
            ->when((! Auth::user()->hasPermissionTo('travel_requisitions.view')) && Gate::check('do-employee-actions'), function (Builder $q) {
                /** @var \App\Models\User $user */
                $user = Auth::user();
                $q->where('employee_id', $user->employee->id);
            })
            ->when((! Auth::user()->hasPermissionTo('travel_requisitions.view')) && ! Gate::check('do-employee-actions'), function (Builder $q) {
                // This user does not have permissions to view other's travel_requisitions, and they are not an employee
                $q->where('id', -1);
            })
            ->paginate(10);

        return view('livewire.requisitions.director.list-travel-requisitions', compact('requisitions'));
    }
}
