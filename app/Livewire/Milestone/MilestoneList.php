<?php

namespace App\Livewire\Milestone;

use App\Models\Milestone;
use Livewire\Component;
use Livewire\WithPagination;

class MilestoneList extends Component
{
    use WithPagination;

    public $deleteId;

    public $project_id;

    public function mount($id)
    {
        $this->project_id = $id;
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $issue = Milestone::findorfail($this->deleteId);

        $issue->delete();
        session()->flash('message.success', ' Milestone has been deleted successfully!');

        return redirect()->route('project.milestones');
    }

    public function render()
    {
        // $milestones = Milestone::with('project')->orderBy('name')->paginate(10);
        $query = Milestone::with('project')->orderBy('name');

        $query->whereHas('project', function ($q) {
            $q->where('id', $this->project_id);
        });

        $milestones = $query->paginate(10);

        return view('livewire.milestone.milestone-list', compact('milestones'));
    }
}
