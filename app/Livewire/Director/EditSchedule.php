<?php

namespace App\Livewire\Director;

use App\Mail\Gc\Schedule as MailGcSchedule;
use App\Models\Director\Schedule;
use App\Models\Director\SheduleMedia as ScheduleMedia;
use App\Models\Employee;
use App\Models\User;
use App\Notifications\Gc\Schedule as GcSchedule;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;
use Mail;
use Notification;

class EditSchedule extends Component
{
    use WithFileUploads;

    public Schedule $schedule;

    public ?string $title;

    public $start_date;

    public $end_date;

    public ?string $start_time;

    public ?string $end_time;

    public ?int $attatchment_to = -1;

    public ?string $location;

    public ?string $description;

    public ?int $department_id;

    public ?string $time;

    public $media_path;

    public $status;

    public $status_options;

    public ?string $current_path;

    public ?int $attatchment_to_partner = -1;

    public ?int $attatchment_to_donor = -1;

    public int $max_size = 1024 * 256; // 256mb

    public ?bool $all_day;

    public $disabled;

    #[Computed]
    public function users(): Collection
    {
        return User::query()
            ->select('id', 'first_name', 'surname')
            ->orderBy('first_name')
            ->get();
    }

    #[Computed]
    public function employees(): Collection
    {
        return Employee::query()
            ->select('id', 'name', 'surname')
            ->orderBy('name')
            ->get();
    }

    public function rules()
    {
        $max_size = 1024 * 256; // 256mb

        return [
            'title' => 'required|string',
            'description' => 'nullable|string',
            // 'attatchment_to' => 'nullable|integer|exists:employees,id',
            'attatchment_to_partner' => 'nullable|integer|exists:users,id',
            'attatchment_to_donor' => 'nullable|integer|exists:users,id',
            'media_path' => "nullable|max:{$max_size}",
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'location' => 'nullable|string',
            'time' => 'nullable|string',
            'status' => 'nullable|string',
            'all_day' => 'nullable|boolean',
        ];
    }

    public function updated($property)
    {
        if ($property == 'all_day') {
            $this->start_time = null;
            $this->end_time = null;
        }
    }

    public function mount(?int $schedule_id = null)
    {
        $this->schedule = $schedule_id
            ? Schedule::query()->with('currentMedia', 'partner', 'donor', 'employee')->findOrFail($schedule_id)
            : new Schedule;

        $this->title = $this->schedule->title;
        $this->start_date = $this->schedule->start_date ? $this->schedule->start_date->format('Y-m-d') : '';
        $this->end_date = $this->schedule->end_date?->format('Y-m-d');
        $this->location = $this->schedule?->location ?? '';
        $this->description = $this->schedule?->description ?? '';
        $this->start_time = $this->schedule?->start_time ?? '';
        $this->end_time = $this->schedule?->end_time ?? '';
        $this->attatchment_to = $this->schedule?->attatchment_to ?? -1;
        $this->attatchment_to_partner = $this->schedule?->attatchment_to_partner ?? -1;
        $this->attatchment_to_donor = $this->schedule?->attatchment_to_donor ?? -1;
        $this->current_path = $this->media_path = $this->schedule->currentMedia?->path ?? '';
        // $this->status_options = Schedule::STATUS_OPTIONS;
        $this->time = $this->schedule?->time ?? '';
        $this->all_day = (bool) $this->schedule->all_day;
    }

    public function render()
    {

        return view('livewire.director.edit-schedule');
    }

    public function submit()
    {

        $this->validate();

        try {
            \DB::beginTransaction();

            $this->schedule->title = $this->title;
            $this->schedule->start_date = $this->start_date;
            $this->schedule->end_date = $this->end_date;
            $this->schedule->location = $this->location;
            $this->schedule->start_time = $this->start_time ?? null;
            $this->schedule->end_time = $this->end_time ?? null;
            $this->schedule->description = $this->description;
            $this->schedule->all_day = $this->all_day ? $this->schedule->all_day ?? now() : null;
            // $this->schedule->time = $this->all_day ? $this->all_day : (($this->start_time ? $this->start_time : null) -($this->end_time ? $this->end_time : null));
            $this->schedule->save();

            if (gettype($this->media_path) != 'string') {
                $schedule_media = new ScheduleMedia;
                $schedule_media->schedule_id = $this->schedule->id;
                $schedule_media->path = $this->media_path?->store('public/schedules/files');
                $schedule_media->save();
            }

            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            throw $e;
        }

        Notification::send(auth()->user(), new GcSchedule($this->schedule));

        Mail::to(auth()->user()->email)->send(new MailGcSchedule($this->schedule));

        return redirect()->route('schedules.index')->with('message.success', 'Record saved successfully');
    }
}
