<?php

namespace App\Jobs;

use App\Models\ProjectTimeEntry;
use App\Models\Task;
use App\Models\TimeEntry;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProcessTimeEntry implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $start;

    public $end;

    public $duration;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (session('tasks') && session('start_time')) {
            $this->calculateDuration();
            $this->saveTimeEntry();
        }
    }

    private function calculateDuration()
    {
        $startTime = session('start_time');
        if ($startTime) {
            $this->start = Carbon::parse($startTime);
            $this->end = $this->start->copy()->addMinutes(2); // Adding 10 minutes to the start time
            $this->duration = $this->end->diffInMinutes($this->start);
        }
    }

    private function saveTimeEntry()
    {
        Log::info('tasks:'.session('tasks'));
        $task = Task::with('project')->findorfail(session('tasks'));
        Log::info('Task: '.$task);
        try {
            DB::beginTransaction();
            Log::info('Stop timer');
            $startTime = session('start_time');
            Log::info('Stop timer1');
            $time_entry = TimeEntry::create([
                'user_id' => auth()->user()->id,
                'start_time' => $this->start,
                'end_time' => $this->end,
                'duration' => $this->duration,
            ]);
            Log::info('Stop timer2');
            $selectedTask = session('tasks');
            Log::info('Stop timer3');

            $project_time_entry = new ProjectTimeEntry;
            $project_time_entry->project_id = $task->project->id;
            $project_time_entry->time_entry_id = $time_entry->id;
            $project_time_entry->task_id = $selectedTask;
            $project_time_entry->save();

            Log::info('Stop timer4');
            session()->forget('start_time');
            session()->forget('tasks');
            DB::commit();
        } catch (\Throwable $th) {
            Log::info('Error when saving in time entry: '.$th);

            return;
        }
    }
}
