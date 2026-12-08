<?php

namespace App\Livewire\Director;

use App\Models\Director\Schedule;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class ListSchedules extends Component
{
    public $search;

    public ?int $schedule_id;

    use WithPagination;

    public function render()
    {
        $records = Schedule::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                function (Builder $query) {
                    $query->where('title', 'like', "%{$this->search}%");
                }
            )
            ->paginate(10);

        return view('livewire.director.list-schedules', compact('records'));
    }

    public function markAsDone()
    {

        $schedule = Schedule::query()
            ->findOrFail($this->schedule_id);

        $schedule->status = 'completed';
        $schedule->save();

        return redirect()->route('schedules.index')->with('message.success', 'Schedule completed successfully');
    }

    public function confirmCompletion($id)
    {
        $this->schedule_id = $id;

    }

    public function Cancel()
    {

        $schedule = Schedule::query()
            ->findOrFail($this->schedule_id);

        $schedule->status = 'cancelled';
        $schedule->save();

        return redirect()->route('schedules.index')->with('message.success', 'Schedule cancelled successfully');
    }

    public function confirmCancelling($id)
    {
        $this->schedule_id = $id;

    }
}
