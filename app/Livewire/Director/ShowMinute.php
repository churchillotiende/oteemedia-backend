<?php

namespace App\Livewire\Director;

use App\Mail\SendMinute;
use App\Models\Director\BoardMember;
use App\Models\Director\Minute;
use Livewire\Component;

class ShowMinute extends Component
{
    public Minute $minute;

    public $media_path;

    public $members_data;

    public ?array $selectedMembers;

    public ?bool $selectAll;

    public function mount(int $minute_id)
    {
        $this->minute = Minute::query()->with('currentMedia', 'department')->findOrFail($minute_id);
        $this->media_path = $this->minute->currentMedia?->path ?? '';
        $this->members_data = BoardMember::query()->get();

    }

    public function toggleSelectAll()
    {
        $this->selectedMembers = $this->selectAll ? array_fill_keys($this->getMemberIds(), true) : [];
    }

    public function getMemberIds()
    {
        $members = BoardMember::query()
            ->get();

        return collect($members)->pluck('id')->toArray();
    }

    public function toggleSelectedMember()
    {
        $this->selectAll = false;
    }

    public function render()
    {
        return view('livewire.director.show-minute');
    }

    public function sendEmails()
    {

        $selectedMemberIds = array_keys(array_filter($this->selectedMembers));

        $members = BoardMember::whereIn('id', $selectedMemberIds)->get();

        // Send email to each selected Member
        foreach ($members as $member) {
            \Mail::to($member->email)->send(new SendMinute($this->minute, $member));
        }

        return redirect()->route('minutes.index')
            ->with('message.success', 'Sending emails in the background.');
    }
}
