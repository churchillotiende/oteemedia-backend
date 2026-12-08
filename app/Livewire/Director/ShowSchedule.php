<?php

namespace App\Livewire\Director;

use App\Models\Director\Schedule;
use Livewire\Component;

class ShowSchedule extends Component
{
    public Schedule $schedule;

    public $media_path;

    public function mount(int $schedule_id)
    {
        $this->schedule = Schedule::query()->with('currentMedia', 'department')->findOrFail($schedule_id);

        $this->media_path = $this->schedule->currentMedia?->path ?? '';
    }

    public function render()
    {
        return view('livewire.director.show-schedule');
    }
}
