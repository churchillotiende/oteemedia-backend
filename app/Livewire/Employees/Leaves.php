<?php

namespace App\Livewire\Employees;

use App\Models\Leave;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;

class Leaves extends Component
{
    #[Url]
    public ?string $search;

    public function mount() {}

    public function render()
    {

        $leaves = Leave::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('employee', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.employees.leaves', compact('leaves'));
    }

    public function delete($leave_id)
    {
        $leave_to_be_deleted = Leave::where('id', $leave_id);
        $leave_to_be_deleted->delete();

        return redirect(route('admin.leaves'))->with('message.success', 'Leave Deleted Successfully');
    }
}
