<?php

namespace App\Livewire\Projects;

use App\Models\Task;
use Livewire\Component;

class PartnerTaskList extends Component
{
    public $tasks;

    public $tasksByStatus;

    public $deleteId;

    public $project_id;

    public function mount($id)
    {

        $tasks = Task::where('project_id', $id)->orderBy('status')->get();
        $this->tasksByStatus = $tasks->groupBy('status')->toArray();
        $this->project_id = $id;
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $issue = Task::findorfail($this->deleteId);

        $issue->delete();
        session()->flash('message.success', ' Task has been deleted successfully!');

        return redirect()->route('partner.task-list', $this->project_id);
    }

    public function render()
    {
        return view('livewire.projects.partner-task-list');
    }
}
