<?php

namespace App\Livewire\Travel;

use App\Models\Travel;
use Livewire\Component;
use Livewire\WithPagination;

class TravelApprovalList extends Component
{
    use WithPagination;

    public function approve($id)
    {
        $travel = Travel::findorfail($id);
        $travel->status = 'Approved';
        $travel->save();

        session()->flash('message.success', 'Travel approved successfully');

        return redirect()->route('travel-approval.list');
    }

    public function render()
    {
        $travels = Travel::with('project')
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.travel.travel-approval-list', compact('travels'));
    }
}
