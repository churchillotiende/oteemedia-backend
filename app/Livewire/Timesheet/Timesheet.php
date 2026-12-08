<?php

namespace App\Livewire\Timesheet;

use App\Models\Employee;
use App\Models\Project;
use App\Models\ProjectTimeEntry;
use App\Models\TimeEntry;
use App\Models\TimesheetApproval;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithPagination;

class Timesheet extends Component
{
    use WithPagination;

    public $projectId;

    public $startTime;

    public $endTime;

    public $duration;

    public $selectedProject = [];

    public $timerOn = false;

    public function mount()
    {

        // if (session('projects')) {
        //     $this->selectedProject = session('projects');
        // }

    }

    public function startTimer()
    {
        if (! $this->selectedProject) {
            session()->flash('message.warning', 'Select a project before you start the timer!');

            return;
        }

        if (session('start_time')) {
            session()->flash('message.warning', 'Timer is already on!');

            return;
        }

        foreach ($this->selectedProject as $item) {

            // dd($item);
            TimesheetApproval::create([
                'task_id' => $item,
            ]);
        }

        session()->flash('message.success', 'Project timer will start when approved.');
    }

    // public function startTimer()
    // {
    //     if (! $this->selectedProject) {
    //         session()->flash('message.warning', 'Select a project before you start the timer!');

    //         return;
    //     }

    //     if (session('start_time')) {
    //         session()->flash('message.warning', 'Timer is already on!');

    //         return;
    //     }

    //     $this->timerOn = true;
    //     $this->startTime = now();

    //     session(['start_time' => $this->startTime]);

    //     session(['projects' => $this->selectedProject]);

    //     session()->flash('message.success', 'Project timer started successfully');
    // }

    // public function stopTimer()
    // {
    //     Log::info('Hit stop');
    //     $this->timerOn = false;
    //     $this->endTime = now();
    //     $this->calculateDuration();
    //     $this->saveTimeEntry();

    //     session()->flash('message.success', 'Project timer stoped successfully');

    //     return redirect()->route('project.timesheet');
    // }

    // private function calculateDuration()
    // {
    //     $this->startTime = session('start_time');
    //     if ($this->startTime && $this->endTime) {
    //         $start = Carbon::parse($this->startTime);
    //         $end = Carbon::parse($this->endTime);
    //         $this->duration = $end->diffInMinutes($start);
    //     }
    // }

    // private function saveTimeEntry()
    // {
    //     try {
    //         DB::beginTransaction();
    //         $this->startTime = session('start_time');
    //         $time_entry = TimeEntry::create([
    //             'user_id' => auth()->user()->id,
    //             'start_time' => $this->startTime,
    //             'end_time' => $this->endTime,
    //             'duration' => $this->duration,
    //         ]);

    //         $this->selectedProject = session('projects');

    //         foreach ($this->selectedProject as $item) {
    //             $project_time_entry = new ProjectTimeEntry();
    //             $project_time_entry->project_id = $item;
    //             $project_time_entry->time_entry_id = $time_entry->id;
    //             $project_time_entry->save();
    //         }

    //         session()->forget('start_time');
    //         session()->forget('projects');
    //         DB::commit();
    //     } catch (\Throwable $th) {
    //         Log::info('Error when saving in time entry: '.$th);

    //         return;
    //     }

    //     // Reset values after saving
    //     $this->startTime = null;
    //     $this->endTime = null;
    //     $this->duration = null;
    // }

    public function render()
    {
        $employee = auth()->user()->employee;
        // if ($employee) {
        //     $projects = Project::where('employee_id', $employee->id)->paginate(10);

        // } else {
        //     $projects = [];
        // }

        if ($employee) {
            $projects = $employee->projects()->paginate(10);
            // dd($projects);
        } else {
            $projects = collect(); // Use an empty collection for consistency
        }

        return view('livewire.timesheet.timesheet', compact('projects'));
    }
}
