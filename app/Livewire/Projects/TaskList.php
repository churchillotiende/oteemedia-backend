<?php

namespace App\Livewire\Projects;

use App\Models\Task;
use Auth;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class TaskList extends Component
{
    public $tasksByStatus;

    public $deleteId;

    public $project_id;

    public function mount($id)
    {

        $tasks = Task::query()
            ->where('project_id', $id)
            ->where('user_id', auth()->user()->id)
            ->orderBy('status')->get();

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

        return redirect()->route('project.tasks.list', $this->project_id);
    }

    public function render()
    {
        $query = Task::query()
            ->orderBy('project_id')
            ->with('project')
            ->where('project_id', $this->project_id)
            ->when(! empty($this->project_id), function (Builder $query) {
                $query->where('project_id', $this->project_id);
            })
            // ->when(! empty($this->task_id), function (Builder $query) {
            //     $query->where('id', $this->task_id);
            // })

            ->when((! Auth::user()->hasPermissionTo('tasks.view')) && Gate::check('do-employee-actions'), function (Builder $q) {
                /** @var \App\Models\User $user */
                $user = Auth::user();
                $q->where('user_id', $user->id);
            })
            ->when((! Auth::user()->hasPermissionTo('tasks.view')) && ! Gate::check('do-employee-actions'), function (Builder $q) {
                // This user does not have permissions to view other's tasks, and they are not an employee
                $q->where('id', -1);
            });

        $tasks = $query->orderByDesc('id')->paginate(10);

        $this->tasksByStatus = $tasks->groupBy('status')->toArray();

        return view('livewire.projects.task-list', compact('tasks'));
    }
}
