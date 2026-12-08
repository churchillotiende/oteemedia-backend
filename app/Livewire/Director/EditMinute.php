<?php

namespace App\Livewire\Director;

use App\Models\Department;
use App\Models\Director\Minute;
use App\Models\Director\MinuteMedia;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditMinute extends Component
{
    use WithFileUploads;

    public Minute $minute;

    public ?string $title;

    public ?string $meeting_date;

    public ?string $end_date;

    public ?string $status;

    public ?string $description;

    public ?int $department_id;

    public $media_path;

    public ?string $current_path;

    public int $max_size = 1024 * 256; // 256mb

    #[Computed]
    public function departments(): Collection
    {
        return Department::query()
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
    }

    public function rules()
    {
        $max_size = 1024 * 256; // 256mb

        return [
            'title' => 'required|string',
            'description' => 'nullable|string',
            'meeting_date' => 'nullable|date',
            'media_path' => 'nullable',
        ];
    }

    public function mount(?int $minute_id = null)
    {
        $this->minute = $minute_id
            ? Minute::query()->with('currentMedia', 'department')->findOrFail($minute_id)
            : new Minute;
        $this->title = $this->minute->title;
        $this->meeting_date = $this->minute->meeting_date;
        $this->description = $this->minute->description;
        $this->current_path = $this->media_path = $this->minute->currentMedia?->path ?? '';
    }

    public function render()
    {
        return view('livewire.director.edit-minute');
    }

    public function submit()
    {

        $this->validate();

        try {
            \DB::beginTransaction();

            $this->minute->title = $this->title;
            $this->minute->meeting_date = $this->meeting_date;
            $this->minute->description = $this->description;
            $this->minute->save();

            if (gettype($this->media_path) != 'string') {
                $minute_media = new MinuteMedia;
                $minute_media->minute_id = $this->minute->id;
                $minute_media->path = $this->media_path?->store('public/minutes/files');
                $minute_media->save();
            }

            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            throw $e;
        }

        return redirect()->route('minutes.index')->with('message.success', 'Record saved successfully');
    }
}
