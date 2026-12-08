<?php

namespace App\Livewire\Employees\Leave;

use App\Models\Entitlement;
use App\Models\LeaveType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ListEntitlements extends Component
{
    use WithPagination;

    public ?Collection $leaveTypes;

    public ?string $leave_type;

    public ?int $employee_id;

    public ?Collection $employeeIds;

    #[Url]
    public ?string $search;

    public $deleteId;

    public function loadEntitlementSearchDetails()
    {
        $leaveTypes = LeaveType::query()->select('id', 'name_of_leave_type')->get();
        $this->leaveTypes = $leaveTypes;
        $employeeIds = Entitlement::query()->select('employee_id')->get();
        $this->employeeIds = $employeeIds;
    }

    public function mount()
    {
        $this->loadEntitlementSearchDetails();
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $entitlement = Entitlement::findOrFail($this->deleteId);
        $entitlement->delete();

        return redirect()->route('leave.entitlements.view')->with('message.success', 'Entitlement has beeen deleted successfully');
    }

    public function render()
    {
        $entitlements = Entitlement::query()
            ->when(! empty($this->search), fn (Builder $q) => $q->where('employee_id', $this->employee_id))
            ->when(! empty($this->leave_type), fn (Builder $q) => $q->where('leave_type', 'like', "%{$this->leave_type}%"))
            ->paginate(10);

        return view('livewire.employees.leave.list-entitlements', compact('entitlements'));
    }
}
