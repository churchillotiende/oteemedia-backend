<?php

namespace App\Livewire\Issues;

use App\Models\Issue;
use Livewire\Component;
use Livewire\WithPagination;

class IssueList extends Component
{
    use WithPagination;

    public $selectedStatus;

    public $deleteId;

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $issue = Issue::findorfail($this->deleteId);

        $issue->delete();
        session()->flash('message.success', ' Issue has been deleted successfully!');

        return redirect()->route('project.issues');
    }

    public function render()
    {
        if ($this->selectedStatus) {
            $issues = Issue::query()
                ->accessControlled()
                ->where('status', $this->selectedStatus)
                ->with('project', 'employees')
                ->orderBy('name')
                ->paginate(10);
        } else {
            $issues = Issue::query()->with('project', 'employees')->accessControlled()->orderBy('name')->paginate(10);
        }

        return view('livewire.issues.issue-list', [
            'issues' => $issues,
        ]);
    }
}
