<?php

namespace App\Livewire;

use App\Models\LeaveType as Leave;
use Livewire\Component;
use Livewire\WithPagination;

class ListLeaveTypes extends Component
{
    use WithPagination;

    public $deleteId;

    public function render()
    {
        $leaves = Leave::query()
            ->orderBy('id', 'desc')
            ->get();

        return view('livewire.list-leave-types', compact('leaves'));
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        try {
            \DB::beginTransaction();
            Leave::query()
                ->findOrFail($this->deleteId)
                ->delete();
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            throw $e;
        }

        return redirect()->route('leave.types.view')->with('message.success', 'Record deleted successfully');
    }
}
