<?php

namespace App\Livewire\Employees\Leave;

use App\Models\LeavePeriod;
use Livewire\Component;
use Livewire\WithPagination;

class ListLeavePeriods extends Component
{
    use WithPagination;

    public $deleteId;

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function render()
    {
        $leave_periods = LeavePeriod::query()
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.employees.leave.list-leave-periods', compact('leave_periods'));
    }

    public function delete()
    {
        try {
            LeavePeriod::query()
                ->findOrFail($this->deleteId)
                ->delete();
            \DB::commit();
        } catch (\Exception $e) {
            return redirect()->back()->with('message.error', $e->getMessage());
        }

        return redirect(route('leave.periods.view'))->with('message.success', 'Record Deleted Successfully');
    }
}
