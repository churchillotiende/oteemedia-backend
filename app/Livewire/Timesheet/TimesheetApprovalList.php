<?php

namespace App\Livewire\Timesheet;

use App\Jobs\ProcessTimeEntry;
use App\Models\ProjectTimeEntry;
use App\Models\Task;
use App\Models\TimeEntry;
use App\Models\TimesheetApproval;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithPagination;

class TimesheetApprovalList extends Component
{
    use WithPagination;

    public $startTime;

    public function render()
    {
        $approval_ids = TimesheetApproval::where('status', 'pending')->pluck('task_id')->all();
        // dd($approvals);
        $tasks = Task::whereIn('id', $approval_ids)->with('project')->paginate(10);

        // dd($tasks);
        return view('livewire.timesheet.timesheet-approval-list', compact('tasks'));
    }

    public function approve($id)
    {
        // change status to active
        // start timer for that task
        // save start time in db
        // in timesheet check if task_id has missing end_date
        // if so, highlight the task
        Log::info('Start approve timesheet');
        $task = Task::with('project', 'employee')->findorfail($id);
        // dd($task);
        $approval = TimesheetApproval::where('status', 'pending')
            ->where('task_id', $id)->first();
        $approval->status = 'active';
        $approval->save();
        Log::info('Start approve timesheet1');
        $time_entry = TimeEntry::create([
            'user_id' => $task->employee->user->id,
            'start_time' => now(),
            // 'end_time' => $this->endTime,
            // 'duration' => $this->duration,
        ]);
        Log::info('Start approve timesheet2');
        $project_time_entry = new ProjectTimeEntry;
        $project_time_entry->project_id = $task->project->id;
        $project_time_entry->time_entry_id = $time_entry->id;
        $project_time_entry->task_id = $task->id;
        $project_time_entry->save();
        Log::info('Start approve timesheet3');
        // $this->startTime = now();
        // session(['start_time' => $this->startTime]);

        // session(['tasks' => $id]);

        session()->flash('message.success', 'Task timer has started.');
        // ProcessTimeEntry::dispatch()->delay(now()->addMinutes(2));
    }

    public function decline($id)
    {
        // change status to inactive
        $task = Task::with('project')->findorfail($id);
        // dd($task);
        $approval = TimesheetApproval::where('status', 'pending')
            ->where('task_id', $id)->first();
        $approval->status = 'inactive';
        $approval->save();
    }
}
